<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoEmptyBranches;

use Override;
use PhpParser\Node;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\Block;
use PhpParser\Node\Stmt\Catch_;
use PhpParser\Node\Stmt\If_;
use PhpParser\Node\Stmt\Nop;
use PhpParser\Node\Stmt\TryCatch;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports each `if`, `elseif`, `else` and `catch` whose body does nothing: the code looked for the
 * case and then dropped it.
 *
 * @implements Rule<Stmt>
 */
final readonly class NoEmptyBranchesRule implements Rule
{
    private const string ACT_OR_TURN_ROUND = 'Act on the case, or turn the condition round so that only the cases that need something done have a branch.';

    #[Override]
    public function getNodeType(): string
    {
        return Stmt::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        return match (true) {
            $node instanceof If_ => self::ofIf($node),
            $node instanceof TryCatch => self::ofTry($node),
            default => [],
        };
    }

    /**
     * @return list<IdentifierRuleError>
     */
    private static function ofIf(If_ $if): array
    {
        $errors = [];

        if (self::isEmpty($if->stmts)) {
            $errors[] = self::error('if', '`if`', 'case it tests for', self::ACT_OR_TURN_ROUND, $if);
        }

        foreach ($if->elseifs as $elseif) {
            if (self::isEmpty($elseif->stmts)) {
                $errors[] = self::error('elseif', '`elseif`', 'case it tests for', self::ACT_OR_TURN_ROUND, $elseif);
            }
        }

        if ($if->else !== null && self::isEmpty($if->else->stmts)) {
            $errors[] = self::error('else', '`else`', 'case left over', 'Act on the case, or delete the `else`.', $if->else);
        }

        return $errors;
    }

    /**
     * @return list<IdentifierRuleError>
     */
    private static function ofTry(TryCatch $try): array
    {
        $errors = [];

        foreach ($try->catches as $catch) {
            if (self::isEmpty($catch->stmts)) {
                $errors[] = self::error(
                    'catch',
                    sprintf('`catch (%s)`', self::caught($catch)),
                    'exception',
                    'Turn the exception into a value that says what failed, or don\'t catch it.',
                    $catch,
                );
            }
        }

        return $errors;
    }

    private static function caught(Catch_ $catch): string
    {
        return implode('|', array_map(static fn (Name $type): string => $type->getLast(), $catch->types));
    }

    /**
     * Whether the statements do nothing. php-parser leaves out a lone `;`, and gives a comment with
     * no statement after it a Nop to hold it.
     *
     * @param array<Stmt> $statements
     */
    private static function isEmpty(array $statements): bool
    {
        foreach ($statements as $statement) {
            if ($statement instanceof Nop || ($statement instanceof Block && self::isEmpty($statement->stmts))) {
                continue;
            }

            return false;
        }

        return true;
    }

    private static function error(string $what, string $branch, string $dropped, string $tip, Node $node): IdentifierRuleError
    {
        return RuleErrorBuilder::message(sprintf('This %s does nothing, so the %s is dropped without a word.', $branch, $dropped))
            ->identifier('noEmptyBranches.' . $what)
            ->line($node->getStartLine())
            ->tip($tip)
            ->build();
    }
}
