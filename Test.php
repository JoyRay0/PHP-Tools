<?php

class Test{

    private int $passed = 0;
    private int $failed = 0;
    private int $total = 0;
    private string $green_color ="\033[32m";
    private string $red_color = "\033[31m";
    private string $bold_text = "\033[1m";
    private string $reset = "\033[0m";

    public function add(string $name, callable $callback) : void{

        $this->total++;

        try{

            $callback();

            $this->passed++;
            echo " {$this->bold_text}{$this->green_color}✓ PASS:{$this->reset} {$name}\n";

        }catch(Throwable $e){

            $this->failed++;
            echo " {$this->bold_text}{$this->red_color}✗ FAIL:{$this->reset} {$name}\n";
            echo "  " . $e->getMessage() . "\n\n";


        }

    }

    public function assertEquals(mixed $expected, mixed $actual) : void{

        if($expected !== $actual){

            throw new RuntimeException(

                "Expected " . var_export($expected, true) .
                ", Got " . var_export($actual, true)

            );

        }

    }

    public function assertTrue(bool $value) : void{

        $this->assertEquals(true, $value);

    }

    public function assertFalse(bool $value) : void{

        $this->assertEquals(false, $value);

    }

    public function assertNull(null $value) : void{

        $this->assertEquals(null, $value);

    }

    public function assertNotNull(mixed $value) : void{

        if ($value === null) {

            throw new RuntimeException("Expected non-null value");

        }

    }

    public function assertCount(int $expected, array $array) : void{

        $this->assertEquals($expected, count($array));

    }

     public function assertContains($needle, $haystack): void{

        $result = is_array($haystack)
            ? in_array($needle, $haystack, true)
            : (is_string($haystack) && str_contains($haystack, (string) $needle));

        $this->assertTrue($result);
    }


    public function summary() : void{

        echo "\n------------------------------------\n\n";
        echo " {$this->bold_text}PASSED :{$this->reset} {$this->passed}\n";
        echo " {$this->bold_text}FAILED :{$this->reset} {$this->failed}\n";
        echo " {$this->bold_text}TOTAL  :{$this->reset} {$this->total}\n";
        echo "\n------------------------------------\n\n";

    }

}

/*

// =================================
// Example Class
// =================================

class Calculator
{
    public function add(int $a, int $b): int
    {
        return $a + $b;
    }

    public function isEven(int $number): bool
    {
        return $number % 2 === 0;
    }
}


// =================================
// Run Tests
// =================================


$test = new Test();

$calculator = new Calculator();

$test->add("Addition Test", function () use ($test, $calculator) {
    $test->assertEquals(11, $calculator->add(5, 5));
});

$test->add("Even Number Test", function () use ($test, $calculator) {
    $test->assertTrue($calculator->isEven(10));
});

$test->add("Odd Number Test", function () use ($test, $calculator) {
    $test->assertFalse($calculator->isEven(7));
});

$test->add("Null Test", function () use ($test) {
    $test->assertNull(null);
});

$test->add("Array Count Test", function () use ($test) {
    $test->assertCount(3, [10, 20, 30]);
});

$test->add("Contains Test", function () use ($test) {
    $test->assertContains("PHP", ["PHP", "Java", "Go"]);
});

$test->summary();
*/