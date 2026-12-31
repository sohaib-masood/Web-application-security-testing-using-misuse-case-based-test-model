# Web Application Security Testing Using Misuse Case Based Test Model

This repository contains the source code and Natural Language Processing (NLP) implementation developed for the study "Web Application Security Testing Using Misuse Case Based Test Model." The proposed approach takes misuse case specifications written in Restricted Misuse Case Modeling notation as input. The misuse case descriptions are processed using Natural Language Processing (NLP) techniques, including tokenization, keyword extraction, and part-of-speech tagging, to extract security-relevant information. The extracted information is then mapped to the corresponding class model, and Object Constraint Language (OCL) constraints are generated using the proposed algorithm. These constraints are subsequently used for web application security test case generation. The repository also contains the complete source code of the second case study application (IMS) and the supplementary mutation analysis data of both case studies.

## Contents

* `Raw Data for Web Application Security Testing.xlsx` – Curated raw data containing the misuse case specifications used in this study.
* `Tokenization code.py` – Performs tokenization of misuse case specifications.
* `Keywords matcher.py` – Identifies security-related keywords from misuse case descriptions.
* `POS tagging.py` – Performs Part-of-Speech (POS) tagging using spaCy.
* `Pattern based labelling code.py` – Labels extracted information using predefined linguistic patterns.
* `Specification parser code.py`, `Algorithm 1 Test Model Graph code.py`, `Algorithm 2 Test Sequences code.py`, `Algorithm 4 OCL Constraints code.py` – Python implementation of Algorithm 1 (test model graph), Algorithm 2 (test sequences) and Algorithm 4 (OCL constraints, using the constraint pattern grammar of Algorithm 3).
* `Injection attack misuse case specification.txt` – Injection attack misuse case specification (Table 3), the input of the algorithm scripts.
* `bypass_authorization_misuse_case.txt` and `bypass_class_model.use` – Bypass authorization misuse case specification (Table 2) and its class model, a second input for the algorithm scripts.
* `Algorithms described in manuscript.md` – Algorithms presented in the research paper.
* `Misusecase_specifications_final.ipynb` – Google Colab notebook. The first five cells are the NLP steps of the scripts above. The remaining cells evaluate the NLP steps (precision, recall, F1-score) and contain the test model graph, test sequence generation, and the analysis of ten specification defects.
* `OCL_USE/injection_table5_exact.use` – USE specification (class model and the four OCL constraints of Table 5) of the injection attack misuse case.
* `Case Study 1 Php Source Code.php` – Source code used in the first case study.
* `Case Study 2 Php Source code.php` – Source code used in the second case study.
* `Case_Study_2_LMS/` – Complete source code of the IMS web application (Case Study 2), the mutation analysis files, the XSS mutants, and the application characteristics.
* `Case_Study_1_HMS/` – Application characteristics of the HMS (Case Study 1) and the list of the 43 mutants of login.php with test inputs and results (38 of 43 killed). The HMS source code is not included.

## Dataset Information

This repository includes the curated raw data used in the study. The file Raw Data for Web Application Security Testing.xlsx contains two misuse case specifications:

* Bypass Authorization – A hypothetical misuse case used to illustrate the proposed methodology.
* Injection Attack – The misuse case used for the case study and evaluation presented in the manuscript. These misuse case specifications serve as the input to the proposed NLP-based framework.

## Code Information

The source code implements the NLP-based preprocessing of the misuse case specifications presented in the manuscript. The implementation includes tokenization, keyword extraction, Part-of-Speech (POS) tagging, and pattern-based labeling. The extracted information is manually mapped to the class model to support the proposed misuse case-based security testing framework.

Algorithms 1, 2 and 4 are implemented in Python. Algorithm 3 defines the OCL constraint pattern grammar used by Algorithm 4. Run the following commands from the root folder of the repository. Algorithm 1 reads the specification and writes `tmg.json`, Algorithm 2 reads `tmg.json` and writes `test_sequences.json`, and Algorithm 4 reads the specification and the class model and writes `ocl_constraints.json`.

```
python "Algorithm 1 Test Model Graph code.py" "Injection attack misuse case specification.txt"
python "Algorithm 2 Test Sequences code.py" tmg.json
python "Algorithm 4 OCL Constraints code.py" "Injection attack misuse case specification.txt" "OCL_USE/injection_table5_exact.use"
```

For the bypass authorization example, use `bypass_authorization_misuse_case.txt` and `bypass_class_model.use` in place of the injection attack files.

## Case Study Applications and Source Code Availability

Case Study 1 (HMS, hospital management system) is a commercial third-party application. Its source code is owned by a third-party vendor and cannot be redistributed by the authors. The folder `Case_Study_1_HMS` contains the application characteristics (files, lines, controllers, forms, input fields, tables) and the complete list of the 43 mutants inserted into login.php, with the test input and the result of each mutant.

Case Study 2 (IMS, education institution management system) is published with the consent of the client. The folder `Case_Study_2_LMS` contains the complete application source code, the mutation analysis files, and the application characteristics. Database credentials and personal data were removed. Copy `application/config/database.php.example` to `application/config/database.php` and set your own values before running the application.

The files of the mutated modules are also archived at https://zenodo.org/records/25063867.

## Mutation Analysis Summary

| Case study | Mutated code | Mutants | Equivalent | Killed | Mutation score |
|---|---|---|---|---|---|
| Case Study 1 (HMS) | login.php | 43 | 0 | 38 | 88.37% |
| Case Study 2 (IMS) | user_model.php (M1 to M17) and nine form views (XSS mutants M18 to M51) | 51 | 2 | 46 of 49 | 93.88% |
| Both case studies | | 94 | 2 | 84 of 92 | 91.30% |

Mutation score = killed mutants / (total mutants - equivalent mutants) x 100. The CodeIgniter framework code was not mutated in either application.

## Requirements

* Python 3.x
* spaCy (NLP scripts)
* Google Colab (optional)

The Algorithm 1, 2 and 4 scripts use only the Python standard library.

Required Python package for the NLP scripts:

```
pip install spacy
python -m spacy download en_core_web_sm
```

## Evaluation of the Automated Components

The notebook `Misusecase_specifications_final.ipynb` evaluates the automated steps on the injection attack misuse case (Table 3 of the manuscript). Run all cells in Google Colab.

* NLP labeling and keyword detection: the labels are compared with reference labels prepared manually by the authors (20 statements). The notebook reports accuracy, precision, recall, and F1-score. The keyword rule is the rule of the keyword script (every word in capital letters).
* Test model graph and test sequences: Algorithms 1 and 2 generate the graph (21 nodes, 22 edges, Figure 5) and the 7 test sequences listed in the manuscript. The notebook reports node, edge, and branch coverage. Each loop edge is traversed once per test sequence.
* Specification quality: ten defects are introduced into the specification one at a time. The notebook reports how the test sequences change.
* OCL constraints: Algorithm 4 generates the four OCL constraints of Table 5. The file `OCL_USE/injection_table5_exact.use` can be opened in the USE tool. The log reports the four invariants.

The evaluation covers one specification and the reference labels were prepared by the authors. The results therefore do not show general accuracy.

## Usage Instructions

1. Download the repository.
2. Open Raw Data for Web Application Security Testing.xlsx and select a misuse case specification.
3. Copy the selected misuse case specification into the `data` variable in the Python scripts.
4. Install Python and spaCy.
5. Download the English language model for spaCy.
6. Execute the Python scripts in the following order:
   * `Tokenization code.py`
   * `Keywords matcher.py`
   * `POS tagging.py`
   * `Pattern based labelling code.py`
7. Review the extracted information and use it as described in the manuscript.
8. Run Algorithms 1, 2 and 4 with the commands given in Code Information to generate the test model graph, the test sequences and the OCL constraints.

## Methodology

The proposed framework consists of the following steps:

1. Input misuse case specifications written in Restricted Misuse Case Modeling notation.
2. Perform tokenization of the misuse case descriptions.
3. Extract security-related keywords.
4. Apply Part-of-Speech (POS) tagging.
5. Label the extracted information using predefined patterns.
6. Generate Object Constraint Language (OCL) constraints.
7. Generate a test model graph from the misuse case specification.
8. Generate test sequences from the test model graph.
9. Generate test cases from the generated test sequences.

## Citation

This repository accompanies the manuscript entitled Web Application Security Testing Using Misuse Case Based Test Model. If you use the source code or raw dataset provided in this repository for academic or research purposes, please cite the corresponding published article.
