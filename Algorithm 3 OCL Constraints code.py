"""
Algorithm 3: OCL constraint generation from the conditional sentences
of a misuse case specification and the class model.

Usage:
    python "Algorithm 3 OCL Constraints code.py" "Injection attack misuse case specification.txt" "Injection attack class model.use"

Input 1: misuse case specification
Input 2: class model in USE format (its methods are used to name the constraints)
Output : prints the OCL constraints and writes ocl_constraints.json
"""
import re
import sys
import json
import os
import importlib.util

# the specification parser is in the file "Specification parser code.py" of the same folder
_path = os.path.join(os.path.dirname(os.path.abspath(__file__)), "Specification parser code.py")
_spec = importlib.util.spec_from_file_location("spec_parser", _path)
_module = importlib.util.module_from_spec(_spec)
_spec.loader.exec_module(_module)
parse_specification = _module.parse_specification

STOP = {"the", "in", "input", "by", "of", "submitted", "then", "if"}


def read_class_model(path):
    classes, current, in_ops = {}, None, False
    for line in open(path, encoding="utf-8"):
        s = line.strip()
        m = re.match(r"^class\s+(\w+)", s)
        if m:
            current, in_ops = m.group(1), False
            classes[current] = []
        elif s == "operations":
            in_ops = True
        elif s in ("attributes", "end") or s.startswith("association"):
            in_ops = False
        elif in_ops and current:
            m = re.match(r"^(\w+)\(\)", s)
            if m:
                classes[current].append(m.group(1))
    return classes


def conditional_sentences(satf, saf):
    """IF conditions: the first step of every alternative flow."""
    out = []
    for f in satf + saf:
        l, tag, body = f["steps"][0]
        if re.match(r"(?i)^if\b", body):
            out.append(body)
    return out


def parse_cause(sentence):
    """Return (class name, predicate words) of the IF condition."""
    s = re.sub(r"(?i)^if\s+", "", sentence)
    s = re.sub(r",?\s*THEN\.?$", "", s).strip()
    actor = re.search(r"\b(SYSTEM|MALICIOUS_USER)\b", s).group(1)
    cls = actor.capitalize()                       # System, Malicious_user
    predicate = s.split(actor, 1)[1].strip()
    predicate = re.sub(r"\s+in the input$", "", predicate)
    words = [w for w in re.findall(r"[A-Za-z]+", predicate) if w.lower() not in STOP]
    return cls, [w.lower() for w in words]


def match_method(words, methods):
    """Method whose name is built from the predicate words in order (longest wins)."""
    def built_from(name):
        i = 0
        for w in words:
            if name[i:].startswith(w):
                i += len(w)
        return i == len(name)
    cands = [m for m in methods if built_from(m.lower())]
    return max(cands, key=len) if cands else None


def generate_ocl(sentences, classes):
    constraints = []
    for s in sentences:
        cls, words = parse_cause(s)
        method = match_method(words, classes.get(cls, []))
        if method is None:
            raise ValueError(f"No method of class {cls} matches: {s}")
        constraints.append((s, f"{cls}.allInstances().forAll(o|o.{method}() = true)"))
    return constraints


if __name__ == "__main__":
    btf, satf, saf = parse_specification(sys.argv[1])
    classes = read_class_model(sys.argv[2])
    ocl = generate_ocl(conditional_sentences(satf, saf), classes)
    print(f"OCL CONSTRAINTS: {len(ocl)}")
    for s, c in ocl:
        print("  ", s, "\n     =>", c)
    json.dump([c for _, c in ocl], open("ocl_constraints.json", "w"), indent=2)
    print("\nSaved: ocl_constraints.json")
