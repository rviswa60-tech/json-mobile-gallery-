<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile Gallery</title>
    <link rel='stylesheet' type="text/css" href="style.css">
    <script>
        function getDetails() {
            var xmlhttp = new XMLHttpRequest();
            xmlhttp.open("GET", "mobiles.json", false);
            xmlhttp.send();
            
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                var result = xmlhttp.responseText;
                var o = JSON.parse(result);
                var data = "";
                
                for (var i = 0; i < o.length; i++) {
                    data += '<table border="1" cellpadding="0" cellspacing="0">';
                    data += '<tr><th>MODEL</th><td>' + o[i].model + '</td><td rowspan="8" style="padding:0;"><img src="' + o[i].image + '" class="img"></td></tr>';
                    data += '<tr><th>BRAND</th><td>' + o[i].brand + '</td></tr>';
                    data += '<tr><th>MRP</th><td>' + o[i].mrp + '</td></tr>';
                    data += '<tr><th>PRICE</th><td>' + o[i].price + '</td></tr>';
                    data += '<tr><th>RAM</th><td>' + o[i].ram + '</td></tr>';
                    data += '<tr><th>STORAGE</th><td>' + o[i].storage + '</td></tr>';
                    data += '<tr><th>CAMERA</th><td>' + o[i].camera + '</td></tr>';
                    data += '<tr><th>IS AVAILABLE</th><td>' + o[i].isAvaliable + '</td></tr>';
                    data += '</table>';
                }
                
                document.getElementById("show").innerHTML = data;
            }
        }
    </script>
</head>
<body onload="getDetails();">
    <h3>Mobile Gallery by JSON File</h3>
    <div id="show"></div>
</body>
</html>