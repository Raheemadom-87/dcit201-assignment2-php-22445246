<?php

declare(strict_types=1);

// STUDENT NAME: RAHEEM NORTEI ADOM
// STUDENT ID: 22445246
// QUESTION NUMBER: 4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}