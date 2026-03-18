<?php

class User
{
    public string $name = '';

    public function setName(string $name): void
    {
        $name = strtoupper($name);
        $this->name = $name;
    }

    public function show(): void
    {
        echo $this->name;
    }
}

$u = new User();

$u->setName('sharif');

$u->show();