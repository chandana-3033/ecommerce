function searchProducts()
{

let input=document.getElementById("search").value.toUpperCase();

let cards=document.getElementsByClassName("card");

for(let i=0;i<cards.length;i++)
{

let title=cards[i].getElementsByTagName("h2")[0];

if(title.innerHTML.toUpperCase().indexOf(input)>-1)
{

cards[i].style.display="";

}

else
{

cards[i].style.display="none";

}

}

}