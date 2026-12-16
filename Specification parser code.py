"""
Parser for misuse case specifications written in the RMCM notation.

Every line of the specification file has the form  <line number><TAB><text>
(the line numbers are the line numbers of Table 3 / Table 2 of the manuscript).

parse_specification(path) returns
    btf  : list of basic threat flow steps      (line_no, tag, text)
    satf : list of specific alternative threat flows
           {"name", "rfs", "resume", "steps"}
    saf  : list of specific alternative flows
           {"name", "rfs", "steps"}
RESUME and ENDIF lines are control markers: they do not become nodes.
"""
import re

# step tags such as "BTF 2", "SATF A.1", "SAF 1", "SAF B.2"
TAG_RE = re.compile(r"^((?:BTF|SATF|SAF)(?: [A-Z])?[ .]\s*\d+(?:\.\d+)?)")


def parse_specification(path):
    btf, satf, saf = [], [], []
    current = None            # the flow that receives the next steps
    for raw in open(path, encoding="utf-8"):
        raw = raw.rstrip("\n")
        if not raw.strip():
            continue
        line_no, text = raw.split("\t", 1)
        line_no, text = int(line_no), text.strip()

        if text.startswith("Basic Threat Flow"):
            current = btf
        elif text.startswith("Specific Alternative Threat Flow"):
            flow = {"name": text.split("(")[1].rstrip(")"), "rfs": None,
                    "resume": None, "steps": []}
            satf.append(flow)
            current = flow
        elif text.startswith("Specific Alternative Flow"):
            flow = {"name": text.split("(")[1].rstrip(")"), "rfs": None, "steps": []}
            saf.append(flow)
            current = flow
        elif text.startswith("RFS"):
            current["rfs"] = "BTF " + re.search(r"BTF\s+(\d+)", text).group(1)
        elif TAG_RE.match(text):
            tag = TAG_RE.match(text).group(1)
            body = text[len(tag):].lstrip(". ").strip()
            if body.startswith("RESUME"):                   # control marker, no node
                current["resume"] = "BTF " + re.search(r"BTF\s+(\d+)", body).group(1)
            elif body.startswith("ENDIF") and current is not btf:   # control marker, no node
                pass
            else:
                steps = current if current is btf else current["steps"]
                steps.append((line_no, tag, body))
        # Description, Precondition and Postcondition lines are not part of the flows
    return btf, satf, saf
