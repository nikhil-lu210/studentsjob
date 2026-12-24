# Curated evaluation evidence

This folder is the Git-tracked audit pack for the frozen StudentsJob evaluation.

- Frozen tag: `eval-2026-12-r3`
- Frozen commit: `e924df51d7271f0ec116b4193e8862dfea48d2a9`
- PHPUnit campaign: `phpunit/20261222-110607/`
- JMeter campaign: `jmeter/20261222-111226/`
- Environment record: `environment/environment-20261222-111226.txt`

The tag is unchanged. Later commits on `develop` publish this curated pack so the measured files can be read from GitHub.

## Tracked here

- `phpunit/*/junit.xml` and `phpunit/*/phpunit.log`
- `environment/*.txt`
- JMeter `summary*.csv`, `run-metrics.csv`, `run-resources.csv`, `failed-runs.csv`
- Per-run `metrics.csv` and `resources.csv`
- Per-run `html/statistics.json`
- `SHA256SUMS`

## Left untracked on purpose

- Raw `results.jtl` files
- JMeter HTML dashboards other than `statistics.json`
- JMeter `jmeter.log` files
- `evaluation/jmeter/data/accounts.csv`, which contains synthetic load-test passwords

No tracked file in this pack is larger than 10 MB. The omitted HTML dashboards repeat JMeter UI assets once per run.

## Local machine details that remain in the raw records

Environment records and JMeter logs name the evaluation host and Laragon paths. JUnit XML records absolute test file paths from that machine. Those strings are part of the original measurement files and were left intact.

Checksums for the tracked files are in `SHA256SUMS`.
