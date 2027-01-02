<?php

namespace App\UI\Components;

class QuestionnairePrevious extends Button
{
    protected static ?string $view = 'ui::Questionnaire.questionnaire-previous';
    public function __construct(string $variant = 'outline', string $size = 'default')
    {
        parent::__construct($variant, $size);
    }
}
