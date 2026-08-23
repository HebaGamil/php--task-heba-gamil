<?php

class Employee
{
    private int $id;
    private string $firstName;
    private string $lastName;
    private int $salary;

    public function __construct(
        int $id,
        string $firstName,
        string $lastName,
        int $salary
    ) {
        $this->id = $id;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->salary = $salary;
    }
    public function getId(): int
    {
        return $this->id;
    }
    public function getFirstName(): string
    {
        return $this->firstName;
    }
    public function getLastName(): string
    {
        return $this->lastName;
    }
    public function getName(): string
    {
        return $this->firstName . " " . $this->lastName;
    }
    public function getSalary(): int
    {
        return $this->salary;
    }
    public function setSalary(int $salary): void
    {
        $this->salary = $salary;
    }
    public function getAnnualSalary(): int
    {
        return $this->salary * 12;
    }
    public function raiseSalary(int $percent): int
    {
        $increase = $this->salary * $percent / 100;

        $this->salary = $this->salary + $increase;

        return $this->salary;
    }
    public function toString(): string
    {
        return "Employee[id={$this->id},name={$this->getName()},salary={$this->salary}]";
    }
}
$employee = new Employee(1, "Ahmed", "Ali", 5000);
echo "ID: " . $employee->getId();
echo "<br>";
echo "First Name: " . $employee->getFirstName();
echo "<br>";
echo "Last Name: " . $employee->getLastName();
echo "<br>";
echo "Name: " . $employee->getName();
echo "<br>";
echo "Salary: " . $employee->getSalary();
echo "<br>";
echo "Annual Salary: " . $employee->getAnnualSalary();
echo "<br>";
echo "Employee: " . $employee->toString();
echo "<br>";
echo "New Salary: " . $employee->raiseSalary(10);

?>