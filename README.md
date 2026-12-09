# Academic Certification Management Platform

Historical PHP project for academic certification, courses, students, teachers, progress and warnings. The owner confirms that the two school CSV examples are fictional. Use synthetic data only.

## Focused modernization

Database configuration uses CERT_DB_HOST, CERT_DB_USER and CERT_DB_PASSWORD. The admin login checks password hashes and uses prepared statements; student/teacher login lookups use fixed table names and parameters. Sessions are regenerated on successful login and no longer retain plaintext passwords at these entry points.

The old database schema and remaining CRUD, upload, export, scraper, authorization and CSRF paths have not been comprehensively audited. Do not serve the historical project publicly or use it with real school records. Old credentials should be rotated if reused. Existing plaintext admin passwords will need a reset; no plaintext fallback is supported.

## Reproduce the isolated authentication test

Use PHP 8.2 with mysqli and a disposable MySQL database named courserax. Set the three database environment variables above with local test values, then run:

```bash
php tests/auth_contract.php
```

The test creates temporary tables and synthetic accounts only. It checks valid and invalid credentials, injection rejection, fixed role lookup and exclusion of password hashes from the admin result. The GitHub Actions workflow runs syntax checks and the test against MySQL 8.4. No full web application or Composer dependency audit is claimed.

## Verified revision

Eight authentication checks and six PHP syntax checks passed on MySQL 8.4. [CI evidence](https://github.com/aminegumi/academic-certification-platform/actions/runs/48357401885) · [Merged PR #2](https://github.com/aminegumi/academic-certification-platform/pull/2).
