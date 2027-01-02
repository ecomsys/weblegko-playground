<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class QuestionnaireItem extends Component
{
    protected static ?string $view = 'ui::Questionnaire.questionnaire-item';
    public function __construct(
        public string $name,
        public bool $required = false,
        public bool $skippable = false,
    ) {}
}
