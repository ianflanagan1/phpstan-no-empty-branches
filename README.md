# phpstan-no-empty-branches

A PHPStan rule that reports an `if`, `elseif`, `else` or `catch` that does nothing. The code looked for the case, such as a failure or an exception, and then dropped it, so nobody finds out that it happened.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-empty-branches
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the package is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-empty-branches/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.4+.

## What it reports

A branch whose body is empty, or holds only comments, `;` or empty braces, whatever it tests.

| Identifier | Reports | Fix |
|---|---|---|
| `noEmptyBranches.if`, `noEmptyBranches.elseif` | An `if` or `elseif` | Act on the case, or turn the condition round so that only the cases that need something done have a branch |
| `noEmptyBranches.else` | An `else` | Act on the case, or delete the `else` |
| `noEmptyBranches.catch` | A `catch` | Turn the exception into a value that says what failed, or don't catch it |

```php
if ($orders->save($order) instanceof SaveFailed) {
    // Can't happen                                  // reported: a comment does nothing
}

try {
    return $this->client->get($url);
} catch (ClientException) {                          // reported
}
```

## What it allows

Every other empty body:

- a loop, such as `while (next($items)) {}`, a function, a method and a constructor
- a `try`, a `finally`, a `case` and a `declare`

## What it doesn't find

- A branch that does something of no use, such as `return null;` or `$ignored = true;`.
- A branch after a `return` or a `throw` that always runs, or in a trait no class uses. PHPStan gives rules neither.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan, PHPUnit and Infection, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The tests in `tests/` are built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and PHP-CS-Fixer skip them.

## License

MIT
