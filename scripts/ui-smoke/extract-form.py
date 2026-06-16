#!/usr/bin/env python3
import argparse
import json
import sys
from html.parser import HTMLParser


class FormExtractor(HTMLParser):
    def __init__(self):
        super().__init__()
        self.forms = []
        self._current_form = None
        self._current_select = None
        self._current_option = None
        self._current_textarea_name = None
        self._textarea_parts = []

    def handle_starttag(self, tag, attrs):
        attrs_dict = {k: v if v is not None else "" for k, v in attrs}
        tag = tag.lower()

        if tag == "form":
            self._current_form = {
                "attrs": attrs_dict,
                "fields": {},
            }
            return

        if self._current_form is None:
            return

        if tag == "input":
            name = attrs_dict.get("name", "")
            if name == "":
                return

            input_type = attrs_dict.get("type", "text").lower()
            if input_type in ("checkbox", "radio") and "checked" not in attrs_dict:
                return

            self._current_form["fields"][name] = attrs_dict.get("value", "")
            return

        if tag == "textarea":
            name = attrs_dict.get("name", "")
            if name == "":
                return
            self._current_textarea_name = name
            self._textarea_parts = []
            return

        if tag == "select":
            name = attrs_dict.get("name", "")
            if name == "":
                return
            self._current_select = {
                "name": name,
                "selected": None,
                "first": None,
            }
            return

        if tag == "option" and self._current_select is not None:
            self._current_option = {
                "value": attrs_dict.get("value", ""),
                "selected": "selected" in attrs_dict,
            }

    def handle_endtag(self, tag):
        tag = tag.lower()

        if self._current_form is None:
            return

        if tag == "option" and self._current_option is not None and self._current_select is not None:
            value = self._current_option.get("value", "")
            if self._current_select["first"] is None:
                self._current_select["first"] = value
            if self._current_option.get("selected"):
                self._current_select["selected"] = value
            self._current_option = None
            return

        if tag == "select" and self._current_select is not None:
            chosen = self._current_select["selected"]
            if chosen is None:
                chosen = self._current_select["first"]
            if chosen is None:
                chosen = ""
            self._current_form["fields"][self._current_select["name"]] = chosen
            self._current_select = None
            return

        if tag == "textarea" and self._current_textarea_name is not None:
            self._current_form["fields"][self._current_textarea_name] = "".join(self._textarea_parts)
            self._current_textarea_name = None
            self._textarea_parts = []
            return

        if tag == "form":
            self.forms.append(self._current_form)
            self._current_form = None

    def handle_data(self, data):
        if self._current_textarea_name is not None:
            self._textarea_parts.append(data)


def pick_form(forms, form_id, action_contains, index):
    filtered = forms

    if form_id:
        filtered = [f for f in filtered if f["attrs"].get("id", "") == form_id]
    if action_contains:
        filtered = [f for f in filtered if action_contains in f["attrs"].get("action", "")]

    if not filtered:
        raise RuntimeError("No matching form found in HTML document.")

    if index < 0 or index >= len(filtered):
        raise RuntimeError(f"Requested form index {index} is out of range for {len(filtered)} matches.")

    return filtered[index]


def main():
    parser = argparse.ArgumentParser(description="Extract form action and fields from rendered HTML.")
    parser.add_argument("--html-file", required=True, help="Path to HTML file to parse.")
    parser.add_argument("--form-id", default="", help="Optional form id filter.")
    parser.add_argument("--action-contains", default="", help="Optional action substring filter.")
    parser.add_argument("--index", type=int, default=0, help="Form match index after filtering.")

    args = parser.parse_args()

    try:
        with open(args.html_file, "r", encoding="utf-8") as handle:
            html = handle.read()

        extractor = FormExtractor()
        extractor.feed(html)

        selected = pick_form(extractor.forms, args.form_id, args.action_contains, args.index)
        payload = {
            "action": selected["attrs"].get("action", ""),
            "method": selected["attrs"].get("method", "post").lower(),
            "id": selected["attrs"].get("id", ""),
            "fields": selected["fields"],
        }
        json.dump(payload, sys.stdout)
        sys.stdout.write("\n")
    except Exception as exc:
        print(f"extract-form.py error: {exc}", file=sys.stderr)
        sys.exit(1)


if __name__ == "__main__":
    main()
