"""Creates the developer-level XSS mutants of comand1 (IMS), the second case study.
Only code written or configured by the developers (the application/ folder) is mutated; CodeIgniter (system/) is not touched.

Mutation points (XSS protection in the developer code):
  * every  set_value('field')  in the views. CodeIgniter 3 escapes the value by default (third argument TRUE).
    Mutant: set_value('field')  ->  set_value('field', '', FALSE)      (escaping of the re-displayed value turned off)
  * application/config/config.php:  $config['global_xss_filtering'] = FALSE;  ->  TRUE   (same change as CM077)
Operator: CRP (constant replacement): the escaping flag TRUE -> FALSE, the filter flag FALSE -> TRUE.

Usage (cmd, in the folder of this script):
    python ims_xss_gen.py D:\\wamp64\\www\\comand
Output:
    ims_xss_mutants.csv           one row per mutant
    ims_xss_variants\\IXnn\\...     the mutated copy of the one changed file (same relative path as in the application)"""
import csv, os, re, shutil, sys

if len(sys.argv) < 2:
    sys.exit("usage: python ims_xss_gen.py <path of comand1, e.g. D:\\wamp64\\www\\comand>")
ROOT = sys.argv[1]
APP = os.path.join(ROOT, "application")
OUT = "ims_xss_variants"

# view file -> (handler that re-displays the view after a failed validation, or None if no POST request re-displays it)
REDISPLAY = {
    "views/Income_head.php": "Income_head/create_income_head",
    "views/Expense_head.php": "Income_head/create_expense_head",
    "views/payment_heads_components/Add_income_head.php": "Payment_heads/createIncomeHead",
    "views/payment_heads_components/Add_expense_head.php": "Payment_heads/createExpenseHead",
    "views/New_account.php": "New_account/create",
    "views/Add_university.php": "University/create",
    "views/Add_contact.php": "Contact/create",
    "views/login_form.php": "Dashboard/load",
    "views/Sessions.php": None,      # Sessions/create always redirects; the view is only shown by a GET request
}
SET_VALUE = re.compile(r"set_value\(\s*'([^']+)'\s*\)")

def main():
    rows, n = [], 0
    for rel in sorted(REDISPLAY):
        path = os.path.join(APP, *rel.split("/"))
        if not os.path.exists(path):
            print("not found, skipped:", path); continue
        lines = open(path, encoding="utf-8", errors="replace", newline="").read().split("\n")
        for i, line in enumerate(lines):
            for m in SET_VALUE.finditer(line):
                n += 1; mid = "IX%02d" % n
                field = m.group(1)
                mutated = list(lines)
                mutated[i] = line[:m.start()] + "set_value('%s', '', FALSE)" % field + line[m.end():]
                dst = os.path.join(OUT, mid, "application", *rel.split("/"))
                os.makedirs(os.path.dirname(dst), exist_ok=True)
                with open(dst, "w", encoding="utf-8", newline="") as f: f.write("\n".join(mutated))
                rows.append(dict(id=mid, file="application/" + rel, line=i + 1, field=field,
                                 original="set_value('%s')" % field, mutated="set_value('%s', '', FALSE)" % field,
                                 operator="CRP", variation="escaping flag TRUE -> FALSE",
                                 handler=REDISPLAY[rel] or "", status="", killed_by=""))
    # the global XSS filter switch in the configuration
    cfg = os.path.join(APP, "config", "config.php")
    text = open(cfg, encoding="utf-8", errors="replace", newline="").read()
    old = "$config['global_xss_filtering'] = FALSE;"
    if old in text:
        n += 1; mid = "IX%02d" % n
        line = text[:text.index(old)].count("\n") + 1
        dst = os.path.join(OUT, mid, "application", "config", "config.php")
        os.makedirs(os.path.dirname(dst), exist_ok=True)
        with open(dst, "w", encoding="utf-8", newline="") as f:
            f.write(text.replace(old, "$config['global_xss_filtering'] = TRUE;", 1))
        rows.append(dict(id=mid, file="application/config/config.php", line=line, field="(all)", original=old,
                         mutated="$config['global_xss_filtering'] = TRUE;", operator="CRP", variation="filter flag FALSE -> TRUE",
                         handler="(all)", status="", killed_by=""))
    with open("ims_xss_mutants.csv", "w", newline="", encoding="utf-8") as f:
        w = csv.DictWriter(f, fieldnames=list(rows[0])); w.writeheader(); w.writerows(rows)
    print("%d mutants written to ims_xss_mutants.csv and %s\\" % (len(rows), OUT))
    for r in rows: print("  %s  %-55s line %-4s %-28s %s" % (r["id"], r["file"], r["line"], r["field"], r["handler"] or "(no re-display: equivalent)"))

if __name__ == "__main__":
    main()
