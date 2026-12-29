# rector-name-foreach-values-after-plural-variables-and-properties

A Rector rule, published as a Composer package, that names each `foreach` value for the singular of the plural variable or property it loops over.

It decides no name itself: `ForeachValueNames` in phpstan-no-misnamed-foreach-values-over-plural-variables-and-properties does, which this package requires, so that the PHPStan rule reports exactly what this rule leaves. Change what a value should be called there, and only whether a renaming is safe here (`ForeachValueRenamer`). rector-variable-renames, which this package also requires, finds each place that names a variable and what makes any renaming unsafe, such as `compact()`; only what depends on loops is decided here. Skip a renaming that might change what the code does: the PHPStan rule then reports the loop, so skipping is never silent.

## Checks

The project uses its own tools, not the PHP preset, because it supports PHP 8.3 to 8.5 (the CI matrix) and its fixtures in `tests/Fixture/` break rules on purpose.

The git pre-commit hook, `.githooks/pre-commit`, which `task setup` turns on, runs `task pre-commit`. That task refuses to run while the working tree has unstaged changes or untracked files, so commit with `git add -A && git commit -m "…"`. No Claude Code hook checks this project.

Run each as `devbox run -- task <name>`:

| Task | Runs |
|---|---|
| `fix` | `vendor/bin/php-cs-fixer fix --show-progress none`, with `.php-cs-fixer.php` |
| `fix:check` | `vendor/bin/php-cs-fixer check --show-progress none --diff` |
| `lint` | Nothing: the project has no rules of its own yet |
| `analyze` | `vendor/bin/phpstan analyse --no-progress`, with `phpstan.neon` |
| `test:unit` | `vendor/bin/phpunit`, which writes `.php` files among the fixtures while it runs, so don't run PHPStan at the same time |
| `test:mutation` | `vendor/bin/infection` with CI's flags, with `infection.json5`: fails unless every mutant is killed. pcov, its coverage driver, comes from `devbox.json` |
| `test:all` (alias `test`) | `test:unit`, then `test:mutation` |
| `pre-commit` | Refuses unless everything is staged, then `fix`, `lint`, `analyze`, `test:unit`, then `git add -A`; the hook and `task agent:land` run it |
| `check` | `fix:check`, `lint`, `analyze`, `test:all`; for CI |

Parallel agent sessions each work in a slot of the agent worktree pool (`task agent:start`; see `~/projects/go/agent-worktrees/README.md`), configured by `.config/agent-worktrees.toml`. A slot is at `~/agent-worktrees/php/rector-rules/name-foreach-values-after-plural-variables-and-properties/slot-NN`, so a path to anything outside the repository must not be relative.

@~/projects/go/agent-worktrees/AGENT.md
