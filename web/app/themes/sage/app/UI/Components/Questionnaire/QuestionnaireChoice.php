<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class QuestionnaireChoice extends Component
{
    protected static ?string $view = 'ui::Questionnaire.questionnaire-choice';
    public function __construct(
        public string $value,
        public string $type = 'radio',
        public ?string $name = null,
        public bool $checked = false,
        public bool $disabled = false,
        public ?string $shortcut = null,
    ) {}
}
