"""
Algorithm 2: Test sequence generation from the test model graph
(depth-first search with a loop counter).

Usage:
    python "Algorithm 2 Test Sequences code.py" tmg.json

Input : tmg.json written by "Algorithm 1 Test Model Graph code.py"
Output: prints the test sequences and writes test_sequences.json
"""
import sys
import json

START, TERMINATE, POST = "START", "TERMINATE", "POSTCONDITION_SUCCESS"


def is_end_node(n):
    return n in (TERMINATE, POST) or n.startswith("ACCESS DENIED")


def generate_test_sequences(E, loop_edges, start=START):
    adj = {}
    for a, b in E:
        adj.setdefault(a, []).append(b)
    TS = []

    def dfs(current, path, loop_counter):
        path.append(current)
        if is_end_node(current):
            TS.append(list(path))
        else:
            for nb in adj.get(current, []):
                if (current, nb) in loop_edges:             # a loop edge is used once per sequence
                    if loop_counter.get((current, nb), 0) < 1:
                        lc = dict(loop_counter)
                        lc[(current, nb)] = 1
                        dfs(nb, path, lc)
                elif nb not in path:                        # every other node once per path
                    dfs(nb, path, dict(loop_counter))
        path.pop()                                          # removelast()

    dfs(start, [], {})

    # numbering as in the list of test sequences in the manuscript: paths without ENDFOR first (success, denied,
    # direct terminate), then the paths that pass through ENDFOR
    def key(p):
        has_endfor = any("ENDFOR" in n for n in p)
        end_rank = 0 if p[-1] == POST else 1 if p[-1].startswith("ACCESS") else 2
        return (has_endfor, end_rank)
    return sorted(TS, key=key)


def show_sequence(path):
    return " -> ".join("Access Denied" if n.startswith("ACCESS DENIED") else
                       "Postcondition Success" if n == POST else
                       "Terminate" if n == TERMINATE else
                       "Start" if n == START else n for n in path)


if __name__ == "__main__":
    tmg = json.load(open(sys.argv[1]))
    E = [tuple(e) for e in tmg["edges"]]
    loops = {tuple(e) for e in tmg["loop_edges"]}
    TS = generate_test_sequences(E, loops)
    print(f"TEST SEQUENCES: {len(TS)}")
    for i, p in enumerate(TS, 1):
        print(f"TEST SEQUENCE {i}: {show_sequence(p)}")
    json.dump(TS, open("test_sequences.json", "w"), indent=2)
    print("\nSaved: test_sequences.json")
