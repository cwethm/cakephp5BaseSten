#!/usr/bin/env bash
# Run only inside an administrator-provisioned private checkout and disposable namespace.
# Database/account creation, seed inventory, dump review, and final removal are administrator steps.

isolated_fail() {
  printf '[isolated] %s\n' "$1" >&2
  return 2
}

isolated_directory() {
  [[ -d "$1" && -O "$1" && "$(realpath -e -- "$1")" == "$1" ]]
}

isolated_file() {
  [[ -f "$1" && -O "$1" && ! -L "$1" && "$(stat -c %h -- "$1")" == 1 ]]
}

isolated_context() {
  local target="$1" key root="${LD_ISOLATED_ROOT:-}" run="${LD_ISOLATED_RUN:-}"
  if [[ -z "${root}" || "${EUID}" == 0 || ! "${run}" =~ ^[a-f0-9]{8,24}$ ]]; then
    isolated_fail 'A non-root task workspace and valid run ID are required.'; return 2
  fi
  for key in $(compgen -e); do
    case "${key}" in
      DATABASE_URL|DATABASE_TEST_URL|DB_ROOT_*|MYSQL_*|MARIADB_*|BASH_ENV|ENV|*_[Pp][Rr][Oo][Xx][Yy])
        isolated_fail 'Unexpected inherited runtime override.'; return 2 ;;
    esac
  done

  local checkout="${root}/checkout" state="${root}/state" path
  if ! isolated_directory "${root}" || [[ "$(stat -c %a -- "${root}")" != 700 ]] ||
    [[ "$(realpath -e -- "${BASH_SOURCE[0]}")" != "${checkout}/scripts/test-db/run-isolated-gates.sh" ]]; then
    isolated_fail 'The runner must be in the private task checkout.'; return 2
  fi
  for path in "${checkout}" "${checkout}/config" "${checkout}/vendor" "${checkout}/node_modules" \
    "${checkout}/scripts/test-db" "${checkout}/scripts/ui-smoke" "${checkout}/tmp" "${checkout}/tmp/cache" \
    "${checkout}/logs" "${state}" "${state}/home" "${state}/tmp" "${state}/cache" "${state}/config" \
    "${state}/sessions" "${state}/phpunit" "${state}/playwright"; do
    if ! isolated_directory "${path}"; then
      isolated_fail 'A required runner directory is not owned or escapes the task workspace.'; return 2
    fi
  done
  for path in "${checkout}/scripts/ui-smoke"/{.ui-smoke.env,.ui-smoke.cookies,.server.log,.server.pid}; do
    if [[ -L "${path}" ]] || { [[ -e "${path}" ]] && ! isolated_file "${path}"; }; then
      isolated_fail 'An unowned smoke runtime file exists.'; return 2
    fi
  done
  path="${checkout}/scripts/ui-smoke/.work"
  if [[ -L "${path}" ]] || { [[ -e "${path}" ]] && ! isolated_directory "${path}"; }; then
    isolated_fail 'An unowned smoke work directory exists.'; return 2
  fi
  local netns pidns
  netns="$(readlink /proc/self/ns/net)" || return 2
  pidns="$(readlink /proc/self/ns/pid)" || return 2
  if [[ "${netns}" != "${LD_ISOLATED_NETNS:-}" || "${pidns}" != "${LD_ISOLATED_PIDNS:-}" ||
    ! "${LD_ISOLATED_LIVE_NETNS:-}" =~ ^net:\[[0-9]+\]$ ||
    ! "${LD_ISOLATED_LIVE_PIDNS:-}" =~ ^pid:\[[0-9]+\]$ ||
    "${netns}" == "${LD_ISOLATED_LIVE_NETNS}" || "${pidns}" == "${LD_ISOLATED_LIVE_PIDNS}" ]] ||
    ! awk 'NR > 1 && $2 == "00000000" { exit 1 }' /proc/net/route; then
    isolated_fail 'The independent task network and process namespaces were not verified.'; return 2
  fi

  if [[ "${LD_ISOLATED_UNIT_DB:-}" != "ld_ssec_unit_${run}" ||
    "${LD_ISOLATED_SEED_DB:-}" != "ld_ssec_seed_${run}" ||
    "${LD_ISOLATED_BROWSER_DB:-}" != "ld_browser_${run}" ||
    ! "${LD_ISOLATED_ACCOUNT_HOST:-}" =~ ^[0-9]+\.[0-9]+\.[0-9]+\.[0-9]+$ ||
    ! "${LD_ISOLATED_UUID:-}" =~ ^[a-f0-9]{8}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{12}$ ||
    -z "${DB_PASSWORD:-}" ]] ||
    ! python3 - "${LD_ISOLATED_HOST:-}" "${LD_ISOLATED_ACCOUNT_HOST}" \
      "${LD_ISOLATED_PORT:-}" "${LD_ISOLATED_SERVER_PORT:-}" <<'PY'
import ipaddress, sys

try:
    server, account = map(ipaddress.IPv4Address, sys.argv[1:3])
    assert server != account
    for ip in (server, account):
        assert not (ip.is_unspecified or ip.is_loopback or ip.is_link_local or ip.is_multicast or ip.is_reserved)
    assert all(value.isascii() and value.isdecimal() and 0 < int(value) <= 65535 for value in sys.argv[3:])
except (ValueError, AssertionError):
    sys.exit(1)
PY
  then
    isolated_fail 'Invalid explicit isolated database identities.'; return 2
  fi
  local database username="ld_test_${run}"
  case "${target}" in
    unit) database="${LD_ISOLATED_UNIT_DB}" ;;
    seed) database="${LD_ISOLATED_SEED_DB}"; username="ld_seed_${run}" ;;
    seed-reader) database="${LD_ISOLATED_SEED_DB}" ;;
    browser) database="${LD_ISOLATED_BROWSER_DB}" ;;
    *) isolated_fail 'Unknown isolated database target.'; return 2 ;;
  esac
  export LD_ISOLATED_TARGET="${target}" LD_ISOLATED_CHECKOUT="${checkout}" LD_ISOLATED_STATE="${state}"
  export DB_HOST="${LD_ISOLATED_HOST}" DB_PORT="${LD_ISOLATED_PORT}" DB_USERNAME="${username}"
  export DB_DATABASE="${database}" DB_TEST_DATABASE="${database}" DB_PASSWORD
  export HOME="${state}/home" TMPDIR="${state}/tmp" XDG_CACHE_HOME="${state}/cache" XDG_CONFIG_HOME="${state}/config"
  export LD_ISOLATED_SESSIONS="${state}/sessions" XDEBUG_MODE=off APP_ENV=smoke
  umask 077
  cd "${checkout}" || return 2
}

isolated_mysql() {
  MYSQL_PWD="${DB_PASSWORD}" command mysql --no-defaults --protocol=TCP --ssl --connect-timeout=5 \
    --local-infile=0 --batch --raw --skip-column-names --host="${DB_HOST}" --port="${DB_PORT}" \
    --user="${DB_USERNAME}" --database="${DB_DATABASE}" "$@"
}

isolated_verify_database() {
  local identity
  identity="$(isolated_mysql --execute \
    'SELECT DATABASE(), CURRENT_USER(), @@server_uuid, @@port, CURRENT_ROLE();' 2>/dev/null)" ||
    { isolated_fail 'Unable to verify database identity.'; return 2; }
  if [[ "${identity}" != "${DB_DATABASE}"$'\t'"${DB_USERNAME}@${LD_ISOLATED_ACCOUNT_HOST}"$'\t'"${LD_ISOLATED_UUID}"$'\t'"${LD_ISOLATED_SERVER_PORT}"$'\tNONE' ]]; then
    isolated_fail 'Resolved database, account, server, or roles did not match approval.'; return 2
  fi

  # The administrator records the complete SHOW GRANTS output after checking exact scopes.
  local grant_file="${LD_ISOLATED_STATE}/${DB_USERNAME}.grants" grants approved
  if ! isolated_file "${grant_file}" || [[ "$(stat -c %a -- "${grant_file}")" != 600 ]]; then
    isolated_fail 'A private approved grant inventory is required.'; return 2
  fi
  grants="$(isolated_mysql --execute 'SHOW GRANTS FOR CURRENT_USER();' 2>/dev/null | LC_ALL=C sort)" ||
    { isolated_fail 'Unable to verify database grants.'; return 2; }
  approved="$(LC_ALL=C sort "${grant_file}")" || return 2
  if [[ -z "${approved}" || "${grants}" != "${approved}" ]]; then
    isolated_fail 'Effective database grants do not match the approved inventory.'; return 2
  fi
}

isolated_gate_start() {
  local ledger="${LD_ISOLATED_STATE}/ledger.tsv"
  if ! isolated_file "${ledger}" || [[ "$(stat -c %a -- "${ledger}")" != 600 ]]; then
    isolated_fail 'A private administrator resource ledger is required.'; return 2
  fi
  printf '%s\t%s\t%s\t%s\n' "${LD_ISOLATED_UUID}" "${DB_DATABASE}" "${DB_USERNAME}" "$1" >> "${ledger}"
}

isolated_verify_bootstraps() {
  local hash snapshot
  for snapshot in config/bootstrap.php tests/bootstrap.php; do
    case "${snapshot}" in
      config/*) hash="${LD_ISOLATED_BOOTSTRAP_SHA256:-}" ;;
      tests/*) hash="${LD_ISOLATED_TEST_BOOTSTRAP_SHA256:-}" ;;
    esac
    if [[ ! "${hash}" =~ ^[a-f0-9]{64}$ ]] || ! isolated_file "${snapshot}" ||
      ! printf '%s  %s\n' "${hash}" "${snapshot}" | sha256sum --check --status; then
      isolated_fail 'Private bootstrap instrumentation does not match the approved copy.'; return 2
    fi
  done
  php -r 'require "vendor/autoload.php"; require "config/bootstrap.php"; exit(defined("LD_ISOLATED_DB_VERIFIED") ? 0 : 1);' ||
    { isolated_fail 'The Cake runtime guard did not pass.'; return 2; }
}

isolated_listener() {
  # The private PID namespace and the pidfd are independent of the numeric PID in the ledger.
  python3 - "$1" "$2" <<'PY'
import errno
import json
import os
from pathlib import Path
import select
import shutil
import signal
import socket
import subprocess
import sys
import time

action, kind = sys.argv[1:]
checkout = Path(os.environ["LD_ISOLATED_CHECKOUT"])
smoke = checkout / "scripts/ui-smoke"
state = Path(os.environ["LD_ISOLATED_STATE"])
port = 8766 if kind == "browser" else 8765
record_path = smoke / ".server.pid" if kind == "smoke" else state / "port-check.pid"

def refuse(message):
    sys.exit(f"[isolated] {message}")

def free():
    try:
        with socket.socket() as probe:
            probe.setsockopt(socket.SOL_SOCKET, socket.SO_REUSEADDR, 1)
            probe.bind(("127.0.0.1", port))
        return True
    except OSError as error:
        if error.errno != errno.EADDRINUSE:
            raise
        return False

def identity(pid):
    proc = Path("/proc") / str(pid)
    fields = (proc / "stat").read_text().rsplit(") ", 1)[1].split()
    return {
        "pid": pid,
        "start": int(fields[19]),
        "parent": int(fields[1]),
        "uid": proc.stat().st_uid,
        "cwd": os.readlink(proc / "cwd"),
        "exe": os.readlink(proc / "exe"),
        "argv": (proc / "cmdline").read_bytes().decode().rstrip("\0").split("\0"),
    }

if action == "free":
    if not free():
        refuse(f"127.0.0.1:{port} is already in use; no listener was contacted or stopped.")
    sys.exit(0)

exe = shutil.which("php")
if exe is None:
    refuse("PHP executable not found.")
argv = [exe, "-S", "127.0.0.1:8765", "-t", str(smoke if kind == "port-check" else checkout / "webroot")]
if kind == "smoke":
    argv.append(str(checkout / "webroot/index.php"))

if action == "start":
    if not free():
        refuse("127.0.0.1:8765 is already in use; no listener was contacted or stopped.")
    if record_path.exists() or record_path.is_symlink():
        refuse("A listener ledger entry already exists; refusing to reuse it.")
    log = smoke / ".server.log" if kind == "smoke" else state / "port-check.log"
    with os.fdopen(os.open(log, os.O_WRONLY | os.O_APPEND | os.O_CREAT | os.O_NOFOLLOW, 0o600), "ab") as output:
        child = subprocess.Popen(argv, cwd=checkout, stdin=subprocess.DEVNULL, stdout=output, stderr=output,
                                 start_new_session=True)
        fd = os.pidfd_open(child.pid)
        try:
            try:
                record = identity(child.pid)
                if (record["uid"] != os.getuid() or record["parent"] != os.getpid()
                        or record["exe"] != os.path.realpath(exe) or record["argv"] != argv):
                    refuse("New listener identity did not match the command.")
                with record_path.open("x") as ledger:
                    json.dump(record, ledger)
            except BaseException:
                if child.poll() is None:
                    signal.pidfd_send_signal(fd, signal.SIGTERM)
                    child.wait(timeout=5)
                raise
        finally:
            os.close(fd)
    print(f"[isolated] Started {kind} listener (pid {child.pid}).")
elif action == "stop":
    if record_path.is_symlink():
        refuse("Listener ledger cannot be a link.")
    if not record_path.exists():
        sys.exit(0)
    record = json.loads(record_path.read_text())
    pid = record["pid"]
    if type(pid) is not int or pid < 2 or record["argv"] != argv or record["uid"] != os.getuid():
        refuse("Listener ledger does not identify an owned task command.")
    try:
        fd = os.pidfd_open(pid)
    except ProcessLookupError:
        refuse("Recorded listener no longer exists; no process was signaled.")
    try:
        observed = identity(pid)
        parent = observed.pop("parent")
        expected_parent = record.pop("parent")
        if (observed != record or observed["exe"] != os.path.realpath(exe)
                or observed["cwd"] != str(checkout) or parent not in (1, expected_parent)):
            refuse("Listener ownership changed; no process was signaled.")
        signal.pidfd_send_signal(fd, signal.SIGTERM)
        poller = select.poll()
        poller.register(fd, select.POLLIN)
        if not poller.poll(5000):
            refuse("Owned listener did not stop after SIGTERM; cleanup is incomplete.")
    finally:
        os.close(fd)
    record_path.unlink()
    print(f"[isolated] Stopped {kind} listener.")
else:
    refuse("Unknown listener action.")
PY
}

isolated_smoke_cleanup() {
  local status=0
  "$1/stop-server.sh" || status=$?
  "$1/setup.sh" --reset-only || status=$?
  if (( status != 0 )); then
    isolated_fail 'Smoke cleanup failed. Check the private resource ledger.' >&2
    return "${status}"
  fi
}

isolated_provision() {
  local input=plugins/Usermgmt/usermgmt-5.0.1.sql
  local provision=scripts/test-db/provision-test-db.sh target="${DB_DATABASE}" migrations
  if ! printf '%s  %s\n' \
    c8fc81bb8ffc003b3c24b71c1ee79dbfb59bf9c1092efe645c7eb2851817dd6a "${input}" \
    ed0afc7a306440b7cd39bc2fd0802cf3b7061e3f049a72adb8a44837a004e333 "${provision}" | sha256sum --check --status; then
    isolated_fail 'Fixed schema inputs do not match the reviewed checksums.'; return 2
  fi
  migrations="$(printf '%s\n' config/Migrations/*.php plugins/LanguageDictionary/config/Migrations/*.php |
    LC_ALL=C sort | xargs sha256sum | sha256sum)" || return 2
  if [[ "${migrations%% *}" != abbd06228e203351e3527c99c17917575c0061800c239197bd98e20e06215f3a ]] ||
    [[ "$(isolated_mysql --execute 'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE();')" != 0 ]]; then
    isolated_fail 'The migration list changed or the provisioning target is not empty.'; return 2
  fi
  isolated_verify_database
  isolated_mysql --binary-mode < "${input}"
  (
    # R01 reserves DB_DATABASE for the application target; the private config uses DB_TEST_DATABASE.
    unset DB_DATABASE
    mysql() { command mysql --no-defaults --protocol=TCP --ssl --local-infile=0 "$@"; }
    export -f mysql
    bash "${provision}" "${target}"
  )
  echo '[isolated] R01 marks overlapping Phase 1 migrations; language_varieties and orthographies are not provisioned.'
  if [[ "${LD_ISOLATED_TARGET}" == seed ]]; then
    php scripts/test-db/seed-isolated-browser.php
  fi
}

isolated_dump_seed() {
  local proof="${LD_ISOLATED_STATE}/seed-inventory.approved" dump="${LD_ISOLATED_STATE}/seed.sql"
  if ! isolated_file "${proof}" ||
    [[ "$(< "${proof}")" != "${LD_ISOLATED_UUID} ${LD_ISOLATED_SEED_DB}" ]] ||
    [[ -e "${dump}" || -L "${dump}" ]]; then
    isolated_fail 'A reviewed read-only seed inventory and a new dump path are required.'; return 2
  fi
  isolated_verify_database
  (
    set -o noclobber
    MYSQL_PWD="${DB_PASSWORD}" mysqldump --no-defaults --protocol=TCP --ssl \
      --skip-triggers --skip-events --skip-routines --skip-lock-tables --skip-add-locks \
      --skip-disable-keys --single-transaction --no-tablespaces \
      --host="${DB_HOST}" --port="${DB_PORT}" --user="${DB_USERNAME}" "${DB_DATABASE}" > "${dump}"
  )
  echo '[isolated] Seed dump generated privately. Review its exact contents before approving the browser import.'
}

isolated_import_browser() {
  local proof="${LD_ISOLATED_STATE}/seed-dump.sha256" dump="${LD_ISOLATED_STATE}/seed.sql" hash
  if ! isolated_file "${proof}" || ! isolated_file "${dump}"; then
    isolated_fail 'The exact reviewed private seed dump is required.'; return 2
  fi
  hash="$(< "${proof}")"
  if [[ ! "${hash}" =~ ^[a-f0-9]{64}$ ]] ||
    ! printf '%s  %s\n' "${hash}" "${dump}" | sha256sum --check --status ||
    [[ "$(isolated_mysql --execute 'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE();')" != 0 ]]; then
    isolated_fail 'The reviewed dump changed or the browser target is not empty.'; return 2
  fi
  isolated_verify_database
  isolated_mysql --binary-mode < "${dump}"
}

isolated_main() {
  local action="${1:-}" target
  case "${action}:${2:-}" in
    provision:unit|provision:seed) target="$2"; shift 2 ;;
    dump-seed:|import-browser:) target=seed-reader; [[ "${action}" == dump-seed ]] || target=browser; shift ;;
    phpunit:*) target=unit; shift ;;
    g8:|g9:|g12:*) target=browser; shift ;;
    *) isolated_fail 'Usage: run-isolated-gates.sh provision {unit|seed} | dump-seed | import-browser | phpunit | g8 | g9 | g12'; return 2 ;;
  esac
  isolated_context "${target}"
  isolated_gate_start "${action}"
  isolated_verify_database
  if [[ "${target}" != seed-reader ]]; then
    isolated_verify_bootstraps
  fi
  case "${action}" in
    provision) isolated_provision ;;
    dump-seed) isolated_dump_seed ;;
    import-browser) isolated_import_browser ;;
    phpunit) vendor/bin/phpunit --cache-directory "${LD_ISOLATED_STATE}/phpunit" "$@" ;;
    g8|g9)
      export UI_SMOKE_ISOLATED=1 UI_SMOKE_BASE_URL=http://127.0.0.1:8765
      isolated_listener free smoke
      bash scripts/ui-smoke/setup.sh --isolated
      if [[ "${action}" == g8 ]]; then
        bash scripts/ui-smoke/run-all.sh
      else
        bash scripts/ui-smoke/run-full-workflow.sh
      fi ;;
    g12) bash scripts/browser/run-browser.sh --isolated "$@" ;;
  esac
}

if [[ "${BASH_SOURCE[0]}" == "$0" ]]; then
  set -euo pipefail
  isolated_main "$@"
fi
