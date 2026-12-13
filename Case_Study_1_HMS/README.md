# Case Study 1 (HMS) - supplementary data

HMS is a commercial third-party hospital management application. Its license does not permit redistribution of the source code, so the source code is not included here. This folder contains only the data produced by this study.

## Files

| File | Content |
|---|---|
| `HMS_application_characteristics.csv` | Size and structure of the application (files, lines, controllers, forms, input fields, tables). Numbers only. |
| `login_php_mutants.csv` | The 43 mutants inserted into `login.php` (Table 8 of the paper): ID, code line, replaced operator, mutant variations, test input and status. |

## Result

43 mutants, 38 killed, 5 survived (M28, M31, M32, M33, M43). Mutation score = 38/43 = 88.37%.

A mutant is killed if the mutated and the original application behave differently. The test oracle is the observable behavior of the application. The test inputs T1 to T10 are defined in the paper (Table 7).

## Notes

* The mutants were inserted into the developer's code. The code of the CodeIgniter framework was not mutated.
* The application uses the global XSS filter of the CodeIgniter framework. The only XSS protection in the developer's code is the `xss_clean` rule in `login.php` (mutant M28). Apart from this rule, the developer's code has no XSS protection that can be mutated.
* Mutant M28 survived because the global filter still sanitizes the input. Mutants M31 and M32 survived because the application then accepts authentication with a single credential. Mutants M33 and M43 survived because they change internal session data that does not affect the observable output.
* The results of both case studies are combined in the paper: 94 mutants, 2 equivalent, 84 of 92 killed (91.30%). The files are also archived at https://zenodo.org/records/25063867.
