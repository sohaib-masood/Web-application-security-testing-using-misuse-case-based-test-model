"""
Algorithm 1: Test Model Graph (TMG) generation from a misuse case specification.

Usage:
    python "Algorithm 1 Test Model Graph code.py" "Injection attack misuse case specification.txt"

Output: prints the nodes and edges and writes tmg.json
(input of "Algorithm 2 Test Sequences code.py").
"""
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

START, TERMINATE, POST = "START", "TERMINATE", "POSTCONDITION_SUCCESS"


def label(line_no, tag, body):
    if body.startswith("FOREACH"):
        return f"Line {line_no}: foreach role"
    if body.startswith("ENDFOR"):
        return f"Line {line_no}: ENDFOR"
    return f"Line {line_no}: {tag}"


def generate_tmg(btf, satf, saf):
    V, E, loop_edges = [START, TERMINATE], [], set()

    def add_edge(a, b):
        if (a, b) not in E:
            E.append((a, b))

    node = {tag: label(l, tag, b) for (l, tag, b) in btf}
    # R: pairs (RFS_j, ResumeTarget(SATF_j))
    R = {(node[f["rfs"]], node[f["resume"]]) for f in satf}

    loop_start = None
    prev = None
    for i, (l, tag, body) in enumerate(btf):
        n = node[tag]
        V.append(n)
        if i == 0:
            add_edge(START, n)
        if i > 0 and (prev, n) not in R:
            add_edge(prev, n)
        if body.startswith("FOREACH"):
            loop_start = n
        if body.startswith("ENDFOR"):
            add_edge(n, loop_start)                 # back edge
            loop_edges.add((n, loop_start))
            add_edge(loop_start, TERMINATE)         # exit edge
        prev = n

    for f in satf:                                  # specific alternative threat flows
        steps = [label(l, t, b) for (l, t, b) in f["steps"]]
        add_edge(node[f["rfs"]], steps[0])
        for j, n in enumerate(steps):
            V.append(n)
            if j > 0:
                add_edge(steps[j - 1], n)
        add_edge(steps[-1], node[f["resume"]])

    for k, f in enumerate(saf, start=1):            # specific alternative flows
        steps = [label(l, t, b) for (l, t, b) in f["steps"]]
        add_edge(node[f["rfs"]], steps[0])
        for j, n in enumerate(steps):
            V.append(n)
            if j > 0:
                add_edge(steps[j - 1], n)
        denied = f"ACCESS DENIED_{k}"
        V.append(denied)
        add_edge(steps[-1], denied)

    V.append(POST)
    last = btf[-1]
    if last[2].startswith("ENDFOR"):
        add_edge(node[btf[-2][1]], POST)
    else:
        add_edge(node[last[1]], POST)
    return V, E, loop_edges


if __name__ == "__main__":
    btf, satf, saf = parse_specification(sys.argv[1])
    V, E, loops = generate_tmg(btf, satf, saf)
    print(f"TEST MODEL GRAPH: {len(V)} nodes, {len(E)} edges")
    for a, b in E:
        print("  ", a, "->", b)
    json.dump({"nodes": V, "edges": E, "loop_edges": sorted(loops)},
              open("tmg.json", "w"), indent=2)
    print("\nSaved: tmg.json")
