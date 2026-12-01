<?php

$object = new class {
    public function getValues()
    {
        return;
    }
};
-----
<?php

$object = new class {
    public function getValues(): void
    {
        return;
    }
};
