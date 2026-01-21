in profesional software development data must be :
1.correct
2.safe
3.clean
4.secure

this ensures that the data submitted by users meets the required rules n doesnot introduce security risks
without proper validation and sanitization applications are vulnarable to errors


        VALIDATION
This is the process of checking meets specific rules or specifications

is the data correct


        SANITIZATION

THis the process of cleaning data by removing or escaping unwanted or dangerous characters

is the data safe

<!-- types of validation -->

<!-- client side validation -->
client side is performed on the server using html attributes (eg required ,type)-javascript

can be bypassed by disabbling javascrippt


<!-- server side validation -->
this is performed in php after the form is submitted

it cannot be bypassed 


 <!-- php has inbuilt functions for validation -->

 filter_input

 retrives and filters input data in one step

$email=filter_input(INPUT_POST,'email',FILTER_VALIDATE_EMAIL);

IF(!email){
        $errors[]=invalid email
        }


<!-- filter_var -->

filters a variable directly

$age - filter_var($_post['age']),FILTER_VALIDATE_INT;


