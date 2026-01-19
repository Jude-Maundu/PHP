<!-- Abstraction -->
This is the process of hiding implimentation details and exposing essential features of an object
=> in programming terms : abstraction focuses on what an object does not how it does it

It is implimented using abstract classes and abstract methods

These allow developers to define rules, structures and contracts that child classes must follow

It exists to solve several problems is software developmet

<!--
Reducing compexity
Enforcing consistency
Improving Maintainabilty
Supporting Large Systems
Supporting SOLID principles 
 -->

 <!-- Abstarct class -->

 this is a class that cannot be instantiated 
 its meant to be extended
 May contain abstract (=> HAs no body is declared using the keyword -Must be implimented by child class
) and non-abstract method 
 <!-- Syntax -->
abstract class ClassName {
    abstract public function methodName();
}

<!-- Key rules -->

An abstract class cannot be instantiated
It may containd: Properties
                 Normal methods
                 abstractmethods
Child classes must impliment all abstract methods

<!-- Syntax for abstract metohd -->

abstract public function calculate();

<!-- rules  -->

cannot contain code
Must be implimented in child classes
Must maintain the same visibility level

