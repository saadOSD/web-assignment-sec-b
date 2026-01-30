<script>
function searchName(str) {
    let xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("result").innerHTML = this.responseText;
        }
    };
    xmlhttp.open("GET", "search_logic.php?q=" + str, true);
    xmlhttp.send();
}
</script>

<b>SEARCH</b><br>
<input type="text" onkeyup="searchName(this.value)" placeholder="Search By Name">
<div id="result"></div>