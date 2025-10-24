 <?php
 class Person
 {
    private $_nama;
    private $_age;
    function_contruct($nama, $age = 0)
    {
        if(!is_int($age))
    {
        throw new Exception("Cannot assign non integer value to integer field, 'age'");
    }
    $this->_age =$age;
    $this->_nama =$nama;
        }
 public function setAge($age)
    if (!is_inst($age))
   {
    throw new Exception("Cannot assign non integer value to integer field, 'age'");
    }
   $this->_age =$age; 
}
public function yearsToRetire()
{
    return 67 - $this->_age;
}
