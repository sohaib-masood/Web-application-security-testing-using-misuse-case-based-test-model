# Algorithms described in the manuscript

Web application security testing using misuse case-based test model.

## Algorithm 1: Test Model Graph Generation from misuse case specifications

```
Input:  Misuse Case Specification (MCS)
Output: Test Model Graph TMG = (V, E)

Begin
  Initialize: V <- {START, TERMINATE}, E <- {}
  R <- {(RFSj, ResumeTarget(SATFj)) for each SATFj}

  For each step BSi in BTF do
    Create node(BSi)
    V <- V U {BSi}
    If BSi is the first step then
      E <- E U {(START, BSi)}
    End If
    If BSi is not the first step and (previous(BSi), BSi) not in R then
      E <- E U {(previous(BSi), BSi)}
    End If
    If BSi = "FOREACH" then
      LoopStart <- BSi
    End If
    If BSi = "ENDFOR" then
      E <- E U {(BSi, LoopStart)}
      E <- E U {(LoopStart, TERMINATE)}
    End If
  End For

  For each SATFj do
    RFSj <- Reference Flow Step of SATFj
    E <- E U {(RFSj, first(SATFj))}
    For each step TSi in SATFj do
      Create node(TSi)
      V <- V U {TSi}
      If TSi is not the first step then
        E <- E U {(previous(TSi), TSi)}
      End If
    End For
    ResumeTarget <- ResumeTarget(SATFj)
    E <- E U {(last(SATFj), ResumeTarget)}
  End For

  For each SAFk do
    BSx <- Reference Flow Step of SAFk
    E <- E U {(BSx, first(SAFk))}
    For each step SFi in SAFk do
      Create node(SFi)
      V <- V U {SFi}
      If SFi is not the first step then
        E <- E U {(previous(SFi), SFi)}
      End If
    End For
    Create node(ACCESS DENIED_k)
    V <- V U {ACCESS DENIED_k}
    E <- E U {(last(SAFk), ACCESS DENIED_k)}
  End For

  Create node(POSTCONDITION_SUCCESS)
  V <- V U {POSTCONDITION_SUCCESS}
  If last(BTF) = "ENDFOR" then
    E <- E U {(previous(last(BTF)), POSTCONDITION_SUCCESS)}
  Else
    E <- E U {(last(BTF), POSTCONDITION_SUCCESS)}
  End If
  Return TMG = (V, E)
End
```

## Algorithm 2: Test Sequence Generation from Test Model Graph

```
Input:  Test Model Graph (TMG), Start Node (SN),
        End Nodes (EN) = {Access Denied, Postcondition Success, Terminate}
Output: Test Sequences (TS)

function test_seq_generation(TMG, SN, EN)
  TS <- {}
  LoopCounter <- empty_map

  function dfstraversal(current_node, current_testpath, Loopcounter_copy)
    append(current_testpath, current_node)
    If (current_node in EN) then
      TS <- TS U {copy(current_testpath)}
    Else
      For each neighbor_node in getNeighbors_nodes(TMG, current_node) do
        If (isLoopEdge(current_node, neighbor_node)) then
          If (Loopcounter_copy[(current_node, neighbor_node)] < 1) then
            Loopcounter_copy[(current_node, neighbor_node)] <- 1
            dfstraversal(neighbor_node, current_testpath, copy(Loopcounter_copy))
          End If
        Else If (neighbor_node not in current_testpath) then
          dfstraversal(neighbor_node, current_testpath, copy(Loopcounter_copy))
        End If
      End For
    End If
    removelast(current_testpath)
  End dfstraversal

  dfstraversal(SN, empty_list, copy(LoopCounter))
  Return TS
End test_seq_generation
```

## Algorithm 3: OCL Constraint Pattern Grammar

```
Input:  Class model, Cause (IF condition)
Output: OCL constraint

OCLCONSTRAINT <- CLASS.allInstances().forAll(EXPRESSION)
EXPRESSION    <- IF implies THEN
IF            <- o | o.VARIABLE OPERATOR RHS
THEN          <- ignore
VARIABLE      <- attribute of class | association of classes
OPERATOR      <- "="
RHS           <- true | false
Return OCLCONSTRAINT
```

## Algorithm 4: Pseudo-code to generate OCL constraints

```
Inputs: Class model (class, methods), Cause-effect Rule
Output: Set of OCL constraints

function Generate_constraint(class model, cause effect rule)
  Constraint-set <- {}
  For each Cause-Effect Rule do
    Capture Cause and effect
    Parse CAUSE into:
      Object Instance (o)
      VARIABLE (Class Method or Association)
      OPERATOR (=)
      RHS (true | false)
    OCL_constraint <- constraint using the constraint pattern grammar
    Constraint-set <- OCL_constraint U Constraint-set
  End For
  Return Constraint-set
End function
```
