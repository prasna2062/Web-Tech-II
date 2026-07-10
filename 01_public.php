<?php
  echo "<h1>PHP Acess Modifiers: Public Demo</h1>";
  echo "<pre>";

  //example1:Basic students class with unrestricted access
 
  class Student{
    //public property can be accessed,read pr modified from anywhere
    public string $name;

    public function _construct(string $name){
        $this->name=$name;

    }

    //public method is also callable from anywhere
    public function displayProfile(): string{
        return "Student Name:".$this->name;
    }
  }
  //example 2:The danger of public (no encapsulation/validation)
  class Course{
    public string $title;
    public int $credithours; //public allows direct bypass of rules!

    public function _construct(string $title,int $credit){
        $this->title=$title;
        $this->credithours =$credits;
    }
  }
  echo"=====================================================\n";
  echo "Test 1:Unrestricted Read,Write and Method Call\n";
  echo"=====================================================\n";
  //php
  
  $std = new student("Ram Shrestha");
  //1.Reading public property directly from global scope
  echo"1. Reading property directly -> name:".$std->name."\n";
  //2.Modifying public property directly from global scope
  $std->name = "Hari Devkota";
  echo"2.Modifying property directly -> new name:".$std->name."\n";
  //3.Exceuting public method from global scope
  echo"3.Calling public method ->". $std->displayProfile()."\n\n";
  echo"======================================================\n";
  echo"Test 2: THE ENCAPSULATION CRACK (WHY PUBLIC CAN BE DANGEROUS)\n";
  echo"======================================================\n";
  $course= new Course("Web Technology II",3);
  echo"Initial state -> Course:{$course->title}(Credits: {$course->credithours})\n";
  //Bypassing logic:public properties let external scripts set corrupted states
  echo"Attempting to change credits to an invalid number(-99)...\n";
  $couse->credithours= -99;
  echo"Current state->Course:{$course->title}(Credit:{$course->credithours})[CORRUPTED STATE SUCCESSFUL]\n";
  echo"Conclusion:Public visibility offers no protection or data validation gates.\n";
  echo "</pre>";
  
  ?>