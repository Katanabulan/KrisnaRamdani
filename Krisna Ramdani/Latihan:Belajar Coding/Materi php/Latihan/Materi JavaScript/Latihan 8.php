<html>
<body>
     <script type="text/javascript">
    var d= new Date()
    var weekday= new Array("Senin","Selasa","Rabu","Kamis","jummat","sabtu","Minggu");
    var Monthname= new Array("jan","feb","mar","Apr","mei","jun","jul","agu","Sep","oct","nov","dec");
    document.write(weekday[d.getDay()]+"")
    document.write(d.getDate()+".")
    document.write(Monthname[d.getMonth()]+"")
    document.write(d.getFullYear())
        </script>
    </body>
</html>