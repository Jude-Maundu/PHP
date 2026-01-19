<?php
    abstract class User{
        protected $username;

        public function __construct($username){
            $this->username = $username;
        }
        public function welcome(){

        }
        abstract public function dashboard();  
        
    }
    class Admin extends User{
        public function welcome(){
            echo "Welcome Admin: " . $this->username;
        }
        public function dashboard(){
            echo "Admin dashboard loaded.";
        }
    }
    class Student extends User{
        public function welcome(){
            echo "Welcome Student: " . $this->username;
        }
        public function dashboard(){
            echo "Student dashboard loaded.";
        }
    }
    $admin = new Admin("Charles");
    $admin->welcome();
    echo "<br>";
    $admin->dashboard();



?>