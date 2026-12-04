const sidebar = document.getElementById("Sidebar")
const body = document.getElementById("Body")

function WolfyBarOpen(){
    sidebar.style.display = "Block"
    body.style.overflowY = "Hidden"
    sidebar.style.top = "-100%"
    setTimeout(() => {sidebar.style.top = "0%"}, 1);
}

function WolfyBarClose(){
    sidebar.style.top = "100%"
    body.style.overflowY = "Auto"
    setTimeout(() => {sidebar.style.display = "None"}, 1000);
}