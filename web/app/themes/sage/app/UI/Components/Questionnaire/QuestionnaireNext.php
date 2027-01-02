<?php

namespace App\UI\Components;

class QuestionnaireNext extends Button
{
    protected static ?string $view = 'ui::Questionnaire.questionnaire-next';
    public function __construct(string $variant = 'default', string $size = 'default')
    {
        parent::__construct($variant, $size);
    }
}
