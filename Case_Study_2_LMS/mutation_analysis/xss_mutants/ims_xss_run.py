"""Runs the developer-level XSS mutants of ims_xss_gen.py on comand1 (IMS), the second case study.
Needs: WampServer on, comand1 working on localhost, python packages  requests  and  pymysql  (pip install requests pymysql).
Settings are read from environment variables, so no password is written in a file (cmd):
    set COMAND_USER=<admin user name of comand1>
    set COMAND_PASS=<its password>
    set COMAND_DB_USER=root          (default root)
    set COMAND_DB_PASS=              (default empty)
    set COMAND_DB=comand             (default comand; the database name of comand1)
Usage (in the folder of this script, after  python ims_xss_gen.py D:\\wamp64\\www\\comand):
    python ims_xss_run.py D:\\wamp64\\www\\comand --only IX11,IX24       (a first trial)
    python ims_xss_run.py D:\\wamp64\\www\\comand                        (all mutants)
    options: --base http://localhost/comand/index.php/   --all-inputs (do not stop at the first killing input)

How a set_value() mutant is exercised
  set_value() prints a posted value back into the form only when the form is shown again after a failed validation.
  Each create form of IMS has a duplicate-name check, so the test submits a name that already exists (a seed row,
  inserted by this script and deleted at the end). The form is then shown again with the submitted values.
  The login form is shown again when the password (or the user name) is empty.
Test inputs: T1 (valid values) and T3, T4, T6 (the XSS inputs of Table 7) in each field that the view prints with set_value().
Oracle (observable output): HTTP status, redirect target, PHP/database error in the page, and how often the XSS input appears
  in the page unchanged (raw) and HTML-escaped. A mutant is KILLED if this output differs from the original for any input.
The mutated file is always put back, also after Ctrl+C. Results: ims_xss_results.csv (rows of earlier runs are kept)."""
import csv, os, re, shutil, sys, time
import pymysql, requests

args = [a for a in sys.argv[1:] if not a.startswith("--")]
if not args:
    sys.exit("usage: python ims_xss_run.py <path of comand1, e.g. D:\\wamp64\\www\\comand> [--only IX01,IX02]")
ROOT = args[0]
def opt(name, default=None):
    return next((sys.argv[i + 1] for i in range(len(sys.argv) - 1) if sys.argv[i] == name), default)
BASE = opt("--base", "http://localhost/comand/index.php/")
ONLY = opt("--only"); ONLY = ONLY.split(",") if ONLY else None
ALL_INPUTS = "--all-inputs" in sys.argv
SETTLE_S = 2.5
USER, PASS = os.environ.get("COMAND_USER"), os.environ.get("COMAND_PASS")
DB = dict(host="localhost", user=os.environ.get("COMAND_DB_USER", "root"), password=os.environ.get("COMAND_DB_PASS", ""),
          database=os.environ.get("COMAND_DB", "comand"), charset="utf8")
PAYLOADS = [("T3", "<script>alert('XSS')</script>"), ("T4", "<img src=x onerror=alert('XSS')>"), ("T6", "<svg onload=alert('XSS')>")]
DUPKEY = "MutDupKey01"          # an existing name: makes the duplicate-name check fail, so the form is shown again

# handler -> url, table and column of the duplicate check, the form field checked, valid values (T1), fields printed with set_value()
HANDLERS = {
 "Contact/create": dict(url="contact/create", table="contacts", col="email", key="name",
    fields=dict(name="ValidValueT1", company_name="Company One", email="c1@example.invalid", phone="0300000000",
                address="Address One", city="City One", state="State One", zip_code="44000", country="Pakistan", image="photo.png"),
    targets=["name", "company_name", "email", "phone", "address", "city", "state", "zip_code", "country", "image"]),
 "University/create": dict(url="university/create", table="university", col="uni_name", key="uni_name",
    fields=dict(uni_name="ValidValueT1", contact_name="Contact One", contact_telephone="0300000000", contact_email="c1@example.invalid",
                general_contact_name="General One", general_contact_telephone1="0300000001", general_contact_telephone2="0300000002",
                general_email="g1@example.invalid", uni_address="Address One"),
    targets=["uni_name", "contact_name", "contact_telephone", "contact_email", "general_contact_name",
             "general_contact_telephone1", "general_contact_telephone2", "general_email"]),
 "Income_head/create_income_head": dict(url="income_head/create_income_head", table="income_heads", col="name", key="name",
    fields=dict(name="ValidValueT1", description="Description One"), targets=["name", "description"]),
 "Income_head/create_expense_head": dict(url="income_head/create_expense_head", table="expense_heads", col="name", key="name",
    fields=dict(name="ValidValueT1", description="Description One"), targets=["name", "description"]),
 "Payment_heads/createIncomeHead": dict(url="payment_heads/createIncomeHead", table="income_heads", col="name", key="name",
    fields=dict(name="ValidValueT1", description="Description One"), targets=["name", "description"]),
 "Payment_heads/createExpenseHead": dict(url="payment_heads/createExpenseHead", table="expense_heads", col="name", key="name",
    fields=dict(name="ValidValueT1", description="Description One"), targets=["name", "description"]),
 "New_account/create": dict(url="new_account/create", table="accounts", col="title", key="title",
    fields=dict(title="ValidValueT1", description="Description One", current_balance="100"),
    targets=["title", "description", "current_balance"]),
 "Dashboard/load": dict(url="dashboard/load", table=None, login=True,
    fields=dict(user_name="ValidValueT1", password=""), targets=["user_name", "password"]),
}
PHP_ERR = re.compile(r"(Fatal error|Parse error|Warning</h4>|Notice</h4>|A PHP Error|A Database Error|Uncaught)", re.I)

def escaped(p):
    return p.replace("&", "&amp;").replace("<", "&lt;").replace(">", "&gt;").replace('"', "&quot;").replace("'", "&#039;")

def tests_of(h):
    """(test name, posted values, key value that must exist as a seed row)"""
    out = []
    v = dict(h["fields"])
    if h.get("login"):
        out.append(("T1", v, None))
        for f in h["targets"]:
            for name, p in PAYLOADS:
                v = {"user_name": "", "password": ""}; v[f] = p            # the other field stays empty: validation fails
                out.append((name + ":" + f, v, None))
        return out
    v[h["key"]] = DUPKEY; out.append(("T1", v, DUPKEY))
    for f in h["targets"]:
        for name, p in PAYLOADS:
            v = dict(h["fields"]); v[h["key"]] = DUPKEY; v[f] = p
            out.append((name + ":" + f, v, v[h["key"]]))
    return out

# ------------------------------------------------------------------ database: seed rows for the duplicate check
def db():
    c = pymysql.connect(**DB); c.autocommit(True); return c
_meta = {}
def meta(cur, table):
    if table not in _meta:
        cur.execute("SHOW COLUMNS FROM `%s`" % table); _meta[table] = cur.fetchall()
    return _meta[table]
def pk_of(cur, table):
    return next(c[0] for c in meta(cur, table) if c[3] == "PRI")
SEEDS = []          # (table, pk, id)
SEEDED = set()      # (table, column, value) that really exist
def seed(cur, table, col, value):
    if (table, col, value) in SEEDED: return True
    cur.execute("SELECT COUNT(*) FROM `%s` WHERE `%s` = %%s" % (table, col), (value,))
    if cur.fetchone()[0]: SEEDED.add((table, col, value)); return True
    row = {}
    for name, typ, null, key, default, extra in meta(cur, table):
        if "auto_increment" in extra or null == "YES" or default is not None: continue
        t = typ.lower()
        row[name] = 1 if ("int" in t and name.startswith("is_")) else 0 if ("int" in t or "decimal" in t or "float" in t) else "seed"
    row[col] = value
    try:
        cur.execute("INSERT INTO `%s` (%s) VALUES (%s)" % (table, ", ".join("`%s`" % k for k in row), ", ".join(["%s"] * len(row))),
                    list(row.values()))
        new_id = cur.lastrowid; SEEDS.append((table, pk_of(cur, table), new_id))
    except pymysql.MySQLError:
        return False                                   # e.g. the value is longer than the column
    cur.execute("SELECT COUNT(*) FROM `%s` WHERE `%s` = %%s" % (table, col), (value,))
    if cur.fetchone()[0]: SEEDED.add((table, col, value)); return True
    return False                                       # stored shortened: the duplicate check cannot match it
def remove_seeds():
    if not SEEDS: return
    conn = db()
    try:
        cur = conn.cursor()
        for table, pk, i in SEEDS: cur.execute("DELETE FROM `%s` WHERE `%s` = %%s" % (table, pk), (i,))
    finally:
        conn.close()
    SEEDS.clear(); SEEDED.clear()

# ------------------------------------------------------------------ HTTP
admin = requests.Session()
def login():
    if not USER or not PASS:
        sys.exit("set COMAND_USER and COMAND_PASS first (see the top of this file)")
    admin.post(BASE + "dashboard/load", data=dict(user_name=USER, password=PASS), allow_redirects=True, timeout=20)
    page = admin.get(BASE + "dashboard", timeout=20).text.lower()
    if "logout" not in page and "log out" not in page and 'name="password"' in page:
        sys.exit("login failed: check COMAND_USER, COMAND_PASS and --base")

def observe(h, values):
    """submit one form; return the observable output; delete any row the request created (seed rows are older and stay)"""
    conn = db() if h["table"] else None
    try:
        before = None
        if conn:
            cur = conn.cursor(); pk = pk_of(cur, h["table"])
            cur.execute("SELECT COALESCE(MAX(`%s`),0) FROM `%s`" % (pk, h["table"])); before = cur.fetchone()[0]
        s = requests.Session() if h.get("login") else admin
        try:
            r = s.post(BASE + h["url"], data=values, allow_redirects=False, timeout=30)
            page = r.text
            out = [r.status_code, (r.headers.get("Location") or "").replace(BASE, ""), bool(PHP_ERR.search(page))]
        except requests.RequestException as e:
            page, out = "", ["EXC", type(e).__name__, True]
        for name, p in PAYLOADS:
            if p in values.values(): out += [page.count(p), page.count(escaped(p))]
        if conn:
            cur.execute("DELETE FROM `%s` WHERE `%s` > %%s" % (h["table"], pk), (before,))
        return tuple(out)
    finally:
        if conn: conn.close()

# ------------------------------------------------------------------ mutated files
ORIG = "ims_xss_originals"
def target(rel): return os.path.join(ROOT, *rel.split("/"))
def backup(rel):
    p = os.path.join(ORIG, *rel.split("/"))
    if not os.path.exists(p):
        os.makedirs(os.path.dirname(p), exist_ok=True); shutil.copyfile(target(rel), p)
def restore_all():
    for d, _, files in os.walk(ORIG):
        for f in files:
            src = os.path.join(d, f); rel = os.path.relpath(src, ORIG).replace(os.sep, "/")
            shutil.copyfile(src, target(rel))
def apply(mid, rel):
    backup(rel)
    shutil.copyfile(os.path.join("ims_xss_variants", mid, *rel.split("/")), target(rel)); time.sleep(SETTLE_S)
def put_back(rel):
    shutil.copyfile(os.path.join(ORIG, *rel.split("/")), target(rel)); time.sleep(SETTLE_S)

def main():
    muts = list(csv.DictReader(open("ims_xss_mutants.csv", encoding="utf-8")))
    if os.path.exists("ims_xss_results.csv"):                     # keep the results of earlier runs
        old = {r["id"]: r for r in csv.DictReader(open("ims_xss_results.csv", encoding="utf-8"))}
        for m in muts:
            if m["id"] in old: m["status"], m["killed_by"] = old[m["id"]]["status"], old[m["id"]]["killed_by"]
    restore_all(); login()
    tests, base, usable = {}, {}, {}
    try:
        conn = db()
        try:
            cur = conn.cursor()
            for hk, h in HANDLERS.items():
                tests[hk] = []
                for name, values, key in tests_of(h):
                    if key is not None and not seed(cur, h["table"], h["col"], key):
                        print("  %-32s %-28s not usable: the input is too long for column %s.%s" % (hk, name, h["table"], h["col"]))
                        continue
                    tests[hk].append((name, values))
        finally:
            conn.close()
        print("original application (form shown again = the test reaches set_value):")
        with open("ims_xss_baseline.csv", "w", newline="", encoding="utf-8") as f:
            w = csv.writer(f); w.writerow(["handler", "test", "status", "redirect", "php_error", "raw_count", "escaped_count"])
            for hk, h in HANDLERS.items():
                base[hk] = {}
                for name, values in tests[hk]:
                    o = observe(h, values); base[hk][name] = o
                    w.writerow([hk, name] + list(o))
                shown = sum(1 for o in base[hk].values() if o[0] == 200 and not o[1])
                usable[hk] = shown > 0
                print("  %-32s form shown again in %d of %d tests%s" % (hk, shown, len(base[hk]),
                      "" if usable[hk] else "  -> its mutants cannot be exercised, check the seed rows"))
        print()
        for m in muts:
            if ONLY and m["id"] not in ONLY: continue
            if not m["handler"]:
                m["status"], m["killed_by"] = "Equivalent", "no request shows this view with posted data"
                print("%s %-45s %s" % (m["id"], m["file"][-45:], m["status"])); continue
            hks = list(HANDLERS) if m["handler"] == "(all)" else [m["handler"]]
            apply(m["id"], m["file"]); by, err = [], False
            try:
                for hk in hks:
                    for name, values in tests[hk]:
                        o = observe(HANDLERS[hk], values)
                        if o != base[hk][name]:
                            by.append(name if len(hks) == 1 else hk + " " + name)
                            err = err or o[2] and not base[hk][name][2] or o[0] in (500, "EXC")
                            if not ALL_INPUTS: break
                    if by and not ALL_INPUTS: break
            finally:
                put_back(m["file"])
            m["status"] = ("Killed (error)" if err else "Killed") if by else "Survived"
            m["killed_by"] = ", ".join(by)
            print("%s %-45s %-10s %s" % (m["id"], m["file"][-45:], m["status"], m["killed_by"]), flush=True)
            with open("ims_xss_results.csv", "w", newline="", encoding="utf-8") as f:
                w = csv.DictWriter(f, fieldnames=list(muts[0])); w.writeheader(); w.writerows(muts)
    except KeyboardInterrupt:
        print("\nstopped; the original files are put back")
    finally:
        restore_all(); remove_seeds()
    with open("ims_xss_results.csv", "w", newline="", encoding="utf-8") as f:
        w = csv.DictWriter(f, fieldnames=list(muts[0])); w.writeheader(); w.writerows(muts)
    done = [m for m in muts if m["status"]]
    killed = sum(m["status"].startswith("Killed") for m in done)
    eq = sum(m["status"] == "Equivalent" for m in done)
    print("\n%d mutants with a result: %d killed, %d survived, %d equivalent; mutation score %d/%d = %.2f%%"
          % (len(done), killed, sum(m["status"] == "Survived" for m in done), eq, killed, len(done) - eq,
             100.0 * killed / max(1, len(done) - eq)))

if __name__ == "__main__":
    main()
