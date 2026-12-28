<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoEmptyBranches\Tests;

use IanFlanagan\PhpstanRules\NoEmptyBranches\NoEmptyBranchesRule;
use Override;
use PHPStan\Analyser\Error;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoEmptyBranchesRule>
 */
final class NoEmptyBranchesRuleTest extends RuleTestCase
{
    private const string TURN_ROUND = 'Act on the case, or turn the condition round so that only the cases that need something done have a branch.';

    public function test_each_branch_that_is_empty_or_holds_only_comments_or_empty_statements_is_reported(): void
    {
        $this->analyse([__DIR__ . '/data/reported.php'], [
            self::tested('if', 15),
            self::tested('if', 18),
            self::tested('if', 24),
            self::tested('if', 28),
            self::tested('if', 30),
            self::tested('if', 36),
            self::tested('elseif', 48),
            self::tested('elseif', 50),
            ['This `else` does nothing, so the case left over is dropped without a word.', 51, 'Act on the case, or delete the `else`.'],
            self::tested('if', 57),
            self::caught('InvalidArgumentException|Error', 67),
            self::caught('Throwable', 68),
            self::tested('if', 78),
            self::tested('if', 83),
        ]);
    }

    public function test_the_identifier_names_the_kind_of_branch(): void
    {
        $identifiers = array_map(
            static fn (Error $error): ?string => $error->getIdentifier(),
            $this->gatherAnalyserErrors([__DIR__ . '/data/reported.php']),
        );

        self::assertSame(
            ['noEmptyBranches.catch', 'noEmptyBranches.else', 'noEmptyBranches.elseif', 'noEmptyBranches.if'],
            array_values(array_unique(self::sorted($identifiers))),
        );
    }

    public function test_a_branch_in_a_trait_that_a_class_uses_is_reported(): void
    {
        $this->analyse([__DIR__ . '/data/UsesATrait.php', __DIR__ . '/data/UsedByAClass.php'], [
            self::tested('if', 11),
        ]);
    }

    public function test_a_branch_that_acts_and_every_other_empty_body_are_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/allowed.php'], []);
    }

    /**
     * @param array<?string> $names
     * @return list<?string>
     */
    private static function sorted(array $names): array
    {
        sort($names);

        return $names;
    }

    /**
     * @return array{string, int, string}
     */
    private static function tested(string $keyword, int $line): array
    {
        return ["This `{$keyword}` does nothing, so the case it tests for is dropped without a word.", $line, self::TURN_ROUND];
    }

    /**
     * @return array{string, int, string}
     */
    private static function caught(string $types, int $line): array
    {
        return [
            "This `catch ({$types})` does nothing, so the exception is dropped without a word.",
            $line,
            "Turn the exception into a value that says what failed, or don't catch it.",
        ];
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoEmptyBranchesRule::class);
    }
}
