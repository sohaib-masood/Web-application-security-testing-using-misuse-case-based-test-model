# IMS web application (Case Study 2)

Educational institution management system (registration, course management and payment processing), built with CodeIgniter 3 and PHP. This repository accompanies the paper "Web application security testing using misuse case-based test model" (PeerJ Computer Science).

The application is provided with the permission of its owner for research use. Personal data was removed from the database dump and replaced with demo values.

## Setup
1. Create a MySQL database and import `SQL Files/comand.sql`.
2. Copy `application/config/database.php.example` to `application/config/database.php` and set the database name and user.
3. Set `base_url` in `application/config/config.php`.
4. Open the application in a browser. Demo login: user `admin`, password `admin123`.

## Mutation analysis
The mutation analysis in the paper was applied to `application/models/user_model.php`. The mutants, test inputs and results are in the supplementary file of the paper and in the Zenodo record.

## Notes
- Do not deploy this application on a public server. It is meant for research and testing only.
- `application/config/database.php` is excluded by `.gitignore`.
