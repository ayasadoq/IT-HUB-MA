# Contributing

## Branch workflow

- Keep `main` as the stable branch.
- Make changes on short-lived branches created from an up-to-date `main`.
- Use `feat/<short-name>`, `fix/<short-name>`, `docs/<short-name>`, or `chore/<short-name>` for branch names.
- Open a pull request to `main` and review its changes and test results before merging.
- Do not force-push shared branches or commit secrets, local `.env` files, dependencies, or generated test output.

Example:

```powershell
git switch main
git pull --ff-only origin main
git switch -c docs/git-workflow
```

## Commit messages

Use the Conventional Commits style:

```text
<type>: <short description>
```

Common types: `feat`, `fix`, `docs`, `build`, `test`, `refactor`, and `chore`.
Write the subject in the imperative and keep each commit focused on one logical change.

Examples:

```text
fix: apply event category from URL
build: add Docker Compose services
test: cover member registration flow
docs: describe local Docker setup
```

## Before opening a pull request

From the repository root:

```powershell
docker compose config --quiet
docker compose build
docker compose up -d
npm.cmd ci
npx.cmd playwright install chromium
npm.cmd run test:e2e
```

Confirm that the PHP files pass syntax checks, the E2E suite passes, and `git status` contains no secrets or generated files. Stop local services with `docker compose down`; do not add `-v` unless you intend to delete the database volume.

## Repository organization

- Keep `Dockerfile` and `docker-compose.yml` at the repository root so the standard Docker Compose commands work from there.
- Keep Docker-specific server configuration in `docker/`.
- Keep project documentation in `docs/` and browser tests in `tests/e2e/`.
- Keep `.env` local. Commit only `.env.example` with placeholder values.

## GitHub repository settings

If you administer the GitHub repository, protect `main` against force-pushes and deletion, and require pull requests for changes. Require passing status checks once CI checks are configured. For a solo-maintained repository, avoid requiring an independent approval if no second reviewer is available.
