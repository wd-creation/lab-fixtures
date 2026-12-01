# lab-fixtures

Public multi-project fixture repository for [sebastiensondej.fr](https://sebastiensondej.fr) Lab experiments.

## Layout

```
projects/
  pr-review/
    base-app/     # synthetic DDD PHP payment sample
    cases/        # patch.diff + gold.json per case
```

## Source of truth

Fixtures are developed in the main site repo under `lab/fixtures/`, then exported:

```bash
cd ../sebastiensondej.fr/lab
./bin/lab fixtures:export --target=../lab-fixtures/projects/pr-review
```

## Pull requests

GitHub PRs that apply individual cases come **after** `lab dataset:validate` passes. They are not required for the first Lab catalog publish.

## License

Synthetic sample code for evaluation only. No employer code.
