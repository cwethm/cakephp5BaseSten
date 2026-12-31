#!/usr/bin/env bash
set -euo pipefail

fail() {
  printf 'T13 review: %s\n' "$1" >&2
  exit 2
}

[[ "${CODESPACES:-}" == true && "${T13_REVIEW:-}" == 1 && "${DB_HOST:-}" == t13-db &&
   "${DB_PORT:-}" == 3306 && "${DB_USERNAME:-}" == cake && "${DB_DATABASE:-}" == t13review &&
   "${DB_TEST_DATABASE:-}" == t13review && -n "${DB_PASSWORD:-}" ]] ||
  fail 'Run only in the dedicated T13 Codespace.'

cd "$(dirname "${BASH_SOURCE[0]}")/.."
umask 077
unset DATABASE_URL DATABASE_TEST_URL EMAIL_TRANSPORT_DEFAULT_URL
export APP_NAME='T13 disposable review' DEBUG=false
review_dir="${HOME}/.t13-review"
login_file="${review_dir}/login"

db() {
  MYSQL_PWD="${DB_PASSWORD}" mysql --no-defaults --protocol=TCP --connect-timeout=5 \
    --local-infile=0 --host=t13-db --port=3306 --user=cake --database=t13review \
    --batch --skip-column-names "$@"
}

[[ "$(db -e 'SELECT CONCAT(DATABASE(), ":", CURRENT_USER());')" == 't13review:cake@%' ]] ||
  fail 'Unexpected database or account.'
expected_grants=$'GRANT ALL PRIVILEGES ON `t13review`.* TO `cake`@`%`\nGRANT USAGE ON *.* TO `cake`@`%`'
[[ "$(db -e 'SHOW GRANTS FOR CURRENT_USER();' | LC_ALL=C sort)" == "${expected_grants}" ]] ||
  fail 'Database account is not scoped to the review database.'

verify_fixture() {
  local inventory
  inventory="$(db -e '
    SELECT (SELECT COUNT(*) FROM lexical_entries),
           (SELECT COUNT(*) FROM forms),
           (SELECT COUNT(*) FROM form_representations),
           (SELECT COUNT(*) FROM lexical_entries e
             JOIN forms f ON f.lexical_entry_id = e.id
             JOIN form_representations r ON r.form_id = f.id
             WHERE e.id = 900001 AND f.id = 900001 AND r.id = 900001),
           (SELECT COUNT(*) FROM users WHERE id = 1 AND username = "t13-review" AND is_active = 1);')"
  [[ "${inventory}" == $'1\t1\t1\t1\t1' ]] || fail 'The expected review fixture is missing or not unique.'
}

case "${1:-}" in
  setup)
    composer install --no-interaction
    mkdir -p tmp/cache/{models,persistent,views} tmp/sessions logs "${review_dir}"
    if [[ -f "${login_file}" && -f "${review_dir}/salt" ]]; then
      verify_fixture
      exit 0
    fi
    [[ "$(db -e 'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE();')" == 0 ]] ||
      fail 'Review database is not empty. Recreate this disposable Codespace instead of overwriting it.'
    db < plugins/Usermgmt/usermgmt-5.0.1.sql
    export SECURITY_SALT
    SECURITY_SALT="$(php -r 'echo bin2hex(random_bytes(32));')"
    DB_DATABASE=t13unused bash scripts/test-db/provision-test-db.sh t13review
    php .devcontainer/t13-seed.php "${login_file}"
    printf '%s\n' "${SECURITY_SALT}" > "${review_dir}/salt"
    verify_fixture
    printf 'T13 review fixture ready. Login is stored in %s.\n' "${login_file}"
    ;;
  serve)
    [[ -s "${login_file}" && -s "${review_dir}/salt" ]] || fail 'Run setup first.'
    [[ -n "${CODESPACE_NAME:-}" && -n "${GITHUB_CODESPACES_PORT_FORWARDING_DOMAIN:-}" ]] ||
      fail 'Codespaces forwarding URL is unavailable.'
    verify_fixture
    export SECURITY_SALT
    SECURITY_SALT="$(<"${review_dir}/salt")"
    export APP_FULL_BASE_URL="https://${CODESPACE_NAME}-8765.${GITHUB_CODESPACES_PORT_FORWARDING_DOMAIN}"
    exec php bin/cake.php server -H 127.0.0.1 -p 8765
    ;;
  *)
    fail 'Usage: bash .devcontainer/t13-review.sh setup|serve'
    ;;
esac
