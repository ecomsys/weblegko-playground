<?php

namespace App\UI\Components;

class QuestionnaireSkip extends Button
{
    protected static ?string $view = 'ui::Questionnaire.questionnaire-skip';
    public function __construct(string $variant = 'outline', string $size = 'default')
    {
        parent::__construct($variant, $size);
    }
}
