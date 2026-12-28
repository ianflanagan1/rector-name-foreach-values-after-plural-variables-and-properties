# rector-name-foreach-values-after-plural-variables-and-properties

A Rector rule that names each `foreach` value for the singular of the plural variable or property it loops over.

```php
-foreach ($classes as $c) {
-    echo $c;
+foreach ($classes as $class) {
+    echo $class;
 }
```

## Installation

```sh
composer require --dev ianflanagan1/rector-name-foreach-values-after-plural-variables-and-properties
```

Then add the rule to your `rector.php`:

```php
use IanFlanagan\RectorRules\NameForeachValuesAfterPluralVariablesAndProperties\NameForeachValuesAfterPluralVariablesAndPropertiesRector;

return RectorConfig::configure()
    ->withRules([NameForeachValuesAfterPluralVariablesAndPropertiesRector::class]);
```

Requires PHP 8.3+ and Rector 2.8+.

It requires [phpstan-no-misnamed-foreach-values-over-plural-variables-and-properties](https://github.com/ianflanagan1/phpstan-no-misnamed-foreach-values-over-plural-variables-and-properties), whose README says which loops the two rules are about and what counts as a plural. Rector says nothing about a loop it leaves alone, so run that PHPStan rule after this one: it reports each value still misnamed, with what to do.

## What it leaves alone

It renames the value everywhere in the loop, in the closures and arrow functions that take it too, unless that might change what the code does or needs a person's judgement:

- the new name is used in the loop, or is its key's or the value of a loop around it.
- the new name is used elsewhere in the function, a parameter among the uses, or the old one is used outside the loop. A use in another loop that gives the variable its own value first doesn't count, so consecutive loops can share a name.
- either variable is made a reference (`&`, `global`, `static`) and is used outside the loop.
- the function calls `compact()`, `extract()` or `get_defined_vars()`, includes a file, runs `eval` or names a variable in a value (`$$name`).
- a comment in the loop names the variable.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan, PHPUnit and Infection, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit; Infection runs only in `task check`. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The test in `tests/` is built on Rector's `AbstractRectorTestCase` and runs every fixture in `tests/Fixture/`. Each is a `.php.inc` file holding code before the rule, then a `-----` line and the code the rule should produce; a fixture without a `-----` line holds code the rule must leave unchanged. Infection needs a coverage driver such as pcov, and fails unless the tests kill every mutant.

## License

MIT
