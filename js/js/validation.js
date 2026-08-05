function validateForm()
{

var name=document.getElementById("fullname").value;

var email=document.getElementById("email").value;

var phone=document.getElementById("phone").value;

var password=document.getElementById("password").value;

if(name=="")
{
alert("Enter Full Name");
return false;
}

var emailPattern=/^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

if(!email.match(emailPattern))
{
alert("Invalid Email");
return false;
}

var phonePattern=/^[986][0-9]{9}$/;

if(!phone.match(phonePattern))
{
alert("Phone Number Must Start with 9,8 or 6");
return false;
}

if(password.length<6)
{
alert("Password Must Be At Least 6 Characters");
return false;
}

return true;

}

function validateLogin()
{

var email=document.getElementById("email").value;

var password=document.getElementById("password").value;

if(email=="")
{
alert("Enter Email");
return false;
}

if(password=="")
{
alert("Enter Password");
return false;
}

return true;

}