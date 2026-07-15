<?php
 $people=[
    ["Name"=>"Ananya","Age"=>19,"Gender"=>"Female"],
    ["Name"=>"Payal","Age"=>20,"Gender"=>"Female"],
    ["Name"=>"Yadab","Age"=>48,"Gender"=>"Male"],
    ["Name"=>"Prasna","Age"=>21,"Gender"=>"Female"]
 ];
 echo "<table border=1>";
 echo "<tr>
 <th>S.no</th>
 <th>Name</th>
 <th>Age</th>
 <th>Gender</th>
 </tr>";
$n=1;
 foreach ($people as $person){
    echo "<tr>";
    echo "<td>".$n."</td>";
    echo "<td>".$person["Name"]."</td>";
    echo "<td>".$person["Age"]."</td>";
    echo"<td>".$person["Gender"]. "</td>";
     $n++;
     echo "</tr>";
 }
echo" </table>";
?>