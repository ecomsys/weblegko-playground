<?php

namespace App\UI\Components;

class QuestionnaireSubmit extends Button
{
    protected static ?string $view = 'ui::Questionnaire.questionnaire-submit';
    public function __construct(string $variant = 'default', string $size = 'default')
    {
        parent::__construct($variant, $size);
    }
}
