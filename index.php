<?php
   $bagunas_STS = 90;
   $bagunas_UNO = 95;
   $bagunas_PE = 93;
   $bagunas_CTWA = 92;
   $bagunas_CCIC = 89;

   $bagunas_average = ($bagunas_STS + $bagunas_UNO + $bagunas_PE + $bagunas_CTWA + $bagunas_CCIC) / 5;
   
   if($bagunas_average >= 90){
       $letter_grade = "A";
   }
   else if($bagunas_average >= 80){
       $letter_grade = "B";
   }
   else if($bagunas_average >= 70){
       $letter_grade = "C";
   }
   else if($bagunas_average >= 60){
       $letter_grade = "D";
   }
   else { $letter_grade = "F";}
   
   if($bagunas_average >= 74.5){
       $remarks = "Passed";
   }
       else {
           $remarks = "Failed";
       }
       
       echo"<h3>_________________________</h3>";
       echo "<h2>Grade Evaluator</h2>";
       echo "<h4>STS: $bagunas_STS</h4>";
       echo "<h4>UNO: $bagunas_UNO</h4>";
       echo "<h4>PE: $bagunas_PE</h4>";
       echo "<h4>CTWA: $bagunas_CTWA</h4>";
       echo "<h4>CCIC: $bagunas_CCIC</h4>";
       echo"<h3>_________________________</h3>";

       echo "<h3>Average: $bagunas_average</h3>";
       echo "<h3>Remarks: $letter_grade - $remarks</h3>";
       echo"<h3>_________________________</h3>";
   
    
    ?>
