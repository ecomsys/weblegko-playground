<?php

namespace App\UI\Components;

use Weblegko\UI\Components\Component;

class InputOtpSlot extends Component
{
    protected static ?string $view = 'ui::InputOtp.input-otp-slot';
    public function __construct(public int $index = 0) {}
}
