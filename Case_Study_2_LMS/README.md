# Case Study 2: IMS (LMS) web application

Supporting material for the paper "Web application security testing using misuse case-based test model" (PeerJ Computer Science).

IMS is an educational institution management system (sessions, universities, contacts, accounts, and income and payment heads) built with CodeIgniter 3 and PHP. It is provided with the permission of its owner for research use. Personal data was removed from the database dump and replaced with demo values.

The same files are archived at https://zenodo.org/records/25063867.

## Contents
- `IMS/` : the complete application (see setup below).
- `application_characteristics.csv` : size and structure of the application (files, lines, controllers, forms, input fields, tables).
- `Case_Study_2_supplementary.docx` : test inputs (Table 1) and the mutation results (Table 2) with the discussion.
- `mutation_analysis/user_model_original/` : the original `user_model.php` (mutants M1 to M17).
- `mutation_analysis/xss_mutants/` : the XSS mutants M18 to M51 in the view templates. `xss_mutants.csv` lists each mutant (paper ID, folder, file, line, field, original and mutated code, operator). `IX01` to `IX34` hold the mutated files. `ims_xss_gen.py` creates them and `ims_xss_run.py` runs the test inputs.

## Setup
1. Create a MySQL database and import `IMS/SQL Files/comand.sql`.
2. Copy `IMS/application/config/database.php.example` to `database.php` and set the database name and user.
3. Set `base_url` in `IMS/application/config/config.php`.
4. Demo login: user `admin`, password `admin123`.

Do not deploy this application on a public server. It is for research and testing only.

## Notes

* 51 mutants were inserted into the developer's code: M1 to M17 in `user_model.php` and M18 to M51 (XSS mutants) in nine form views. The code of the CodeIgniter framework was not mutated.
* The XSS mutants use the Constant Replacement (CRP) operator. Each mutant changes the escaping flag of `set_value()` from TRUE to FALSE. The test inputs T4 to T6 contain XSS payloads.
* Two mutants (M44 and M45) are equivalent, because the changed line is never executed. From the remaining 49 mutants, 46 were killed and 3 survived (M16, M17 and M18). Mutation score = 46/49 = 93.88%.
* The results of both case studies are combined in the paper: 94 mutants, 2 equivalent, 84 of 92 killed (91.30%).
