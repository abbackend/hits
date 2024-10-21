<?php

namespace Hits\Foundation;

abstract class Action
{
    /** 
     * To handle the action
     * 
     * @return void
     */
    public abstract function handle(): void;
}
