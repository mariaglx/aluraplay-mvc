<?php

namespace CursoMVC\Helper;

trait FlashMessages
{
    private function flashMessage(array $msg): void
    {
        $_SESSION['msg'] = $msg;
    }

}
