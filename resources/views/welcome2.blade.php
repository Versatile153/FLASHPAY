<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<title>FlashPay Products</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#f2f4f7;
padding:20px;
}

.container{
max-width:420px;
margin:auto;
}

.product-card{
background:#fff;
border-radius:15px;
padding:15px;
margin-bottom:20px;
box-shadow:0 4px 12px rgba(0,0,0,.08);
}

.product-content{
display:flex;
gap:15px;
}

.product-image{
width:48%;
position:relative;
}

.product-image img{
width:100%;
height:255px;
object-fit:cover;
border-radius:8px;
}

.times{
position:absolute;
top:0;
right:0;
background:#182b7c;
color:#fff;
padding:6px 14px;
font-size:13px;
border-radius:0 8px 0 8px;
}

.product-name{
position:absolute;
bottom:0;
left:0;
right:0;
padding:10px;
color:#fff;
font-size:24px;
background:linear-gradient(transparent,rgba(0,0,0,.8));
border-radius:0 0 8px 8px;
}

.info{
flex:1;
display:flex;
flex-direction:column;
gap:10px;
}

.info-box{
background:#f4f4f4;
border-radius:8px;
padding:15px;
text-align:center;
}

.info-box h3{
color:#1d2c78;
font-size:28px;
font-weight:700;
}

.info-box p{
color:#555;
margin-top:5px;
font-size:16px;
}

.buy-btn{
margin-top:15px;
width:100%;
padding:15px;
border:none;
background:#1d2c78;
color:#fff;
border-radius:8px;
font-size:18px;
font-weight:600;
cursor:pointer;
transition:.3s;
}

.buy-btn:hover{
background:#13205d;
}

.buy-btn i{
margin-right:8px;
}

@media(max-width:480px){

.product-content{
flex-direction:row;
}

.product-name{
font-size:18px;
}

.info-box h3{
font-size:22px;
}

.buy-btn{
font-size:16px;
}

}

</style>

</head>

<body>

<div class="container" id="products"></div>

<script>

const products=[

{
name:"Dulux -VIP1",
image:"https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=500",
price:3600,
daily:900,
days:120,
profit:108000,
times:"0/1"
},

{
name:"Dulux -VIP2",
image:"https://images.unsplash.com/photo-1609205807107-e8ec2120f9de?w=500",
price:7600,
daily:1900,
days:120,
profit:228000,
times:"0/3"
},

{
name:"Dulux -VIP3",
image:"https://images.unsplash.com/photo-1562259949-e8e7689d7828?w=500",
price:16000,
daily:4200,
days:120,
profit:504000,
times:"0/3"
}

];

const container=document.getElementById("products");

products.forEach(item=>{

container.innerHTML+=`

<div class="product-card">

<div class="product-content">

<div class="product-image">

<img src="${item.image}" alt="${item.name}">

<div class="times">Times ${item.times}</div>

<div class="product-name">${item.name}</div>

</div>

<div class="info">

<div class="info-box">
<h3>₦ ${item.price.toLocaleString()}</h3>
<p>Price</p>
</div>

<div class="info-box">
<h3>₦ ${item.daily.toLocaleString()}</h3>
<p>Daily profit</p>
</div>

<div class="info-box">
<h3>${item.days}</h3>
<p>Days</p>
</div>

<div class="info-box">
<h3>₦ ${item.profit.toLocaleString()}</h3>
<p>Total profit</p>
</div>

</div>

</div>

<button class="buy-btn">
<i class="fa-solid fa-cart-shopping"></i>
Buy now ( ₦${item.price.toLocaleString()} )
</button>

</div>

`;

});

</script>

</body>
</html>