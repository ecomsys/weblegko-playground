<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class QuestionnaireInput extends Component
{
    protected static ?string $view = 'ui::Questionnaire.questionnaire-input';
    public function __construct(public string $type = 'text') {}
}
