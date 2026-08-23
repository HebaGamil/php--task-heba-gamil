<?php
class Account
{
    private string $id;
    private string $name;
    private int $balance = 0;
    public function __construct(string $id, string $name, int $balance = 0)
    {
        $this->id = $id;
        $this->name = $name;
        $this->balance = $balance;
    }
    public function getId(): string
    {
        return $this->id;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getBalance(): int
    {
        return $this->balance;
    }
    public function credit(int $amount): int
    {
        $this->balance += $amount;

        return $this->balance;
    }
    public function debit(int $amount): int
    {
        if ($amount <= $this->balance) {
            $this->balance -= $amount;
        } else {
            echo "Amount exceeded balance<br>";
        }

        return $this->balance;
    }
    public function transferTo(Account $anotherAccount, int $amount): int
    {
        if ($amount <= $this->balance) {

            $this->balance -= $amount;
            $anotherAccount->credit($amount);

        } else {
            echo "Amount exceeded balance<br>";
        }

        return $this->balance;
    }
    public function toString(): string
    {
        return "Account[id={$this->id}, name={$this->name}, balance={$this->balance}]";
    }
}
$account1 = new Account("A001", "Heba", 1000);
$account2 = new Account("A002", "Ahmed", 500);

echo $account1->toString() . "<br>";
echo $account2->toString() . "<br><br>";

echo "After credit: " . $account1->credit(200) . "<br>";

echo "After debit: " . $account1->debit(100) . "<br>";

$account1->transferTo($account2, 300);

echo "<br>";
echo $account1->toString() . "<br>";
echo $account2->toString() . "<br>";

?>