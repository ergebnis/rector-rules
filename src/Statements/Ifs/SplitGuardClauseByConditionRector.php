<?php

declare(strict_types=1);

/**
 * Copyright (c) 2023 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/rector-rules
 */

namespace Ergebnis\Rector\Rules\Statements\Ifs;

use PhpParser\Node;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitorAbstract;
use PhpParser\Token;
use Rector\NodeTypeResolver;
use Rector\PhpParser;
use Rector\Rector;
use Symplify\RuleDocGenerator;

final class SplitGuardClauseByConditionRector extends Rector\AbstractRector
{
    public function getRuleDefinition(): RuleDocGenerator\ValueObject\RuleDefinition
    {
        return new RuleDocGenerator\ValueObject\RuleDefinition(
            'Splits guard clauses that combine conditions with || into one guard clause per condition.',
            [
                new RuleDocGenerator\ValueObject\CodeSample\CodeSample(
                    <<<'CODE_SAMPLE'
                        if ($value < 0 || $value > 100) {
                            throw new \InvalidArgumentException('Value must be between 0 and 100.');
                        }
                        CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
                        if ($value < 0) {
                            throw new \InvalidArgumentException('Value must be between 0 and 100.');
                        }

                        if ($value > 100) {
                            throw new \InvalidArgumentException('Value must be between 0 and 100.');
                        }
                        CODE_SAMPLE
                ),
            ],
        );
    }

    public function getNodeTypes(): array
    {
        return PhpParser\Enum\NodeGroup::STMTS_AWARE;
    }

    public function refactor(Node $node): ?Node
    {
        if ($node instanceof Node\Stmt\Declare_) {
            return null;
        }

        if (!\property_exists($node, 'stmts')) {
            return null;
        }

        if (!\is_array($node->stmts)) {
            return null;
        }

        $tokens = $this->getFile()->getOldTokens();

        if (
            $node instanceof Node\Stmt\Else_
            || $node instanceof Node\Stmt\ElseIf_
        ) {
            if (self::tokenBeforeStatementsOf($node, $tokens) !== '{') {
                return null;
            }
        }

        $hasAlternativeSyntax = false;
        $statementToKeep = null;

        if ($node instanceof Node\Stmt\If_) {
            $tokenBeforeStatements = self::tokenBeforeStatementsOf(
                $node,
                $tokens,
            );

            if ('' === $tokenBeforeStatements) {
                return null;
            }

            if (':' === $tokenBeforeStatements) {
                $hasAlternativeSyntax = true;
                $statementToKeep = self::statementBeforeNextBranch($node);
            }
        }

        $statements = [];
        $hasSplitEveryStatement = true;
        $hasSplitStatement = false;

        foreach ($node->stmts as $statement) {
            if (!$statement instanceof Node\Stmt) {
                return null;
            }

            $guardClauses = [];

            if ($statement !== $statementToKeep) {
                $guardClauses = self::splitGuardClause(
                    $statement,
                    $tokens,
                );
            }

            if (
                [] !== $statements
                && ([] !== $guardClauses || $hasSplitEveryStatement)
                && self::hasBlankLineBefore($statement, $tokens)
            ) {
                $statements[] = new Node\Stmt\Nop();
            }

            if ([] === $guardClauses) {
                $statements[] = $statement;
                $hasSplitEveryStatement = false;

                continue;
            }

            foreach ($guardClauses as $index => $guardClause) {
                if (0 < $index) {
                    $statements[] = new Node\Stmt\Nop();
                }

                $statements[] = $guardClause;
            }

            $hasSplitStatement = true;
        }

        if (!$hasSplitStatement) {
            return null;
        }

        if (
            $hasAlternativeSyntax
            && $hasSplitEveryStatement
        ) {
            return null;
        }

        if (self::hasCodeAfterClosingTag($tokens)) {
            return null;
        }

        $node->stmts = $statements;

        return $node;
    }

    /**
     * @param array<int, Token> $tokens
     *
     * @return list<Node>
     */
    private static function splitGuardClause(
        Node\Stmt $statement,
        array $tokens
    ): array {
        if (!$statement instanceof Node\Stmt\If_) {
            return [];
        }

        if ([] !== $statement->elseifs) {
            return [];
        }

        if ($statement->else instanceof Node\Stmt\Else_) {
            return [];
        }

        if (\count($statement->stmts) !== 1) {
            return [];
        }

        $body = $statement->stmts[0];

        $exit = $body;

        if ($body instanceof Node\Stmt\Expression) {
            $exit = $body->expr;
        }

        if (
            !$exit instanceof Node\Expr\Exit_
            && !$exit instanceof Node\Expr\Throw_
            && !$exit instanceof Node\Stmt\Break_
            && !$exit instanceof Node\Stmt\Continue_
            && !$exit instanceof Node\Stmt\Return_
        ) {
            return [];
        }

        $conditions = self::conditionsFrom($statement->cond);

        if (\count($conditions) === 1) {
            return [];
        }

        if ([] !== $statement->getComments()) {
            $positionBeforeComment = self::startPositionOf($statement) - 1;

            if (
                isset($tokens[$positionBeforeComment])
                && \strpos($tokens[$positionBeforeComment]->text, "\n") === false
            ) {
                return [];
            }
        }

        for ($position = $statement->getStartTokenPos(); $statement->getEndTokenPos() >= $position; ++$position) {
            if (!isset($tokens[$position])) {
                continue;
            }

            if ($tokens[$position]->is(\T_CLOSE_TAG)) {
                return [];
            }

            if ($tokens[$position]->is(\T_START_HEREDOC)) {
                return [];
            }
        }

        $positionsOutsideOfConditions = \range($statement->getStartTokenPos(), self::startPositionOf($body) - 1);

        foreach ($conditions as $condition) {
            $positionsOutsideOfConditions = \array_diff(
                $positionsOutsideOfConditions,
                \range($condition->getStartTokenPos(), $condition->getEndTokenPos()),
            );
        }

        $tokensOutsideOfConditions = \array_intersect_key(
            $tokens,
            \array_flip($positionsOutsideOfConditions),
        );

        foreach ($tokensOutsideOfConditions as $token) {
            if ($token->is(\T_COMMENT)) {
                return [];
            }

            if ($token->is(\T_DOC_COMMENT)) {
                return [];
            }
        }

        $nodeTraverser = new NodeTraverser(new class() extends NodeVisitorAbstract {
            public function enterNode(Node $node): Node
            {
                return clone $node;
            }
        });

        $guardClauses = [];

        foreach ($conditions as $condition) {
            $guardClause = new Node\Stmt\If_($condition, [
                'stmts' => $statement->stmts,
            ]);

            if (self::hasLineBreakBetweenOperands($condition, $tokens)) {
                $guardClause = clone $statement;

                $guardClause->cond = $condition;

                $guardClause->setAttribute(
                    'comments',
                    [],
                );
                $guardClause->setAttribute(
                    NodeTypeResolver\Node\AttributeKey::ORIGINAL_NODE,
                    $statement,
                );
            }

            foreach ($nodeTraverser->traverse([$guardClause]) as $copy) {
                $guardClauses[] = $copy;
            }
        }

        $guardClauses[0]->setAttribute(
            'comments',
            $statement->getComments(),
        );

        return $guardClauses;
    }

    /**
     * @param array<int, Token> $tokens
     */
    private static function hasLineBreakBetweenOperands(
        Node\Expr $condition,
        array $tokens
    ): bool {
        if (
            !$condition instanceof Node\Expr\BinaryOp\BooleanAnd
            && !$condition instanceof Node\Expr\BinaryOp\LogicalAnd
            && !$condition instanceof Node\Expr\BinaryOp\LogicalXor
        ) {
            return false;
        }

        for ($position = $condition->left->getEndTokenPos() + 1; $condition->right->getStartTokenPos() > $position; ++$position) {
            if (!isset($tokens[$position])) {
                continue;
            }

            if (\strpos($tokens[$position]->text, "\n") !== false) {
                return true;
            }
        }

        return self::hasLineBreakBetweenOperands(
            $condition->left,
            $tokens,
        );
    }

    private static function statementBeforeNextBranch(Node\Stmt\If_ $node): ?Node\Stmt
    {
        if (
            [] === $node->elseifs
            && !$node->else instanceof Node\Stmt\Else_
        ) {
            return null;
        }

        foreach (\array_reverse($node->stmts) as $statement) {
            if (!$statement instanceof Node\Stmt\Nop) {
                return $statement;
            }
        }

        return null;
    }

    /**
     * @param Node\Stmt\Else_|Node\Stmt\ElseIf_|Node\Stmt\If_ $node
     * @param array<int, Token>                               $tokens
     */
    private static function tokenBeforeStatementsOf(
        Node $node,
        array $tokens
    ): string {
        if ([] === $node->stmts) {
            return '';
        }

        $position = self::startPositionOf($node->stmts[0]) - 1;

        while (
            isset($tokens[$position])
            && $tokens[$position]->is(\T_WHITESPACE)
        ) {
            --$position;
        }

        if (!isset($tokens[$position])) {
            return '';
        }

        return $tokens[$position]->text;
    }

    /**
     * @param array<int, Token> $tokens
     */
    private static function hasCodeAfterClosingTag(array $tokens): bool
    {
        $hasClosingTag = false;

        foreach ($tokens as $token) {
            if (
                $hasClosingTag
                && '' !== \trim($token->text, " \t\r\n\0")
            ) {
                return true;
            }

            if ($token->is(\T_CLOSE_TAG)) {
                $hasClosingTag = true;
            }
        }

        return false;
    }

    /**
     * @param array<int, Token> $tokens
     */
    private static function hasBlankLineBefore(
        Node\Stmt $statement,
        array $tokens
    ): bool {
        $position = self::startPositionOf($statement) - 1;

        if (!isset($tokens[$position])) {
            return false;
        }

        if (\substr_count($tokens[$position]->text, "\n") > 1) {
            return true;
        }

        return false;
    }

    private static function startPositionOf(Node\Stmt $statement): int
    {
        foreach ($statement->getComments() as $comment) {
            return $comment->getStartTokenPos();
        }

        return $statement->getStartTokenPos();
    }

    /**
     * @return non-empty-list<Node\Expr>
     */
    private static function conditionsFrom(Node\Expr $expr): array
    {
        if (
            !$expr instanceof Node\Expr\BinaryOp\BooleanOr
            && !$expr instanceof Node\Expr\BinaryOp\LogicalOr
        ) {
            return [
                $expr,
            ];
        }

        return \array_merge(
            self::conditionsFrom($expr->left),
            self::conditionsFrom($expr->right),
        );
    }
}
