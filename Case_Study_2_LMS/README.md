# Case Study 2: IMS (LMS) web application

Supporting material for the paper "Web application security testing using misuse case-based test model" (PeerJ Computer Science).

IMS is an educational institution management system (registration, course management, payments) built with CodeIgniter 3 and PHP. It is provided with the permission of its owner for research use. Personal data was removed from the database dump and replaced with demo values.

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
