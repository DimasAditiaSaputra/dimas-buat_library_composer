<?php 

namespace BuatLibraryComposer;

class Customer {
    public function __construct(private string $name)
    {
        
    }

    public function getName(): string{
        return $this->name;
    }
}

?>