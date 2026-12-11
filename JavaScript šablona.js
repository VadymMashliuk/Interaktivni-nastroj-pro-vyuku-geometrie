function vypocitatCtverec()
{
    const delkaStrany = Number(document.getElementById("delkaStrany").value);
    const plochaCtverce = delkaStrany ** 2;
    const obvodCtverce = delkaStrany * 4;
    const uhloprickaCtverce = delkaStrany * Math.sqrt(2);
    document.getElementById("plochaCtverce").textContent = plochaCtverce;
    document.getElementById("obvodCtverce").textContent = obvodCtverce;
    document.getElementById("uhloprickaCtverce").textContent = uhloprickaCtverce;
}
function vypocitatObdelnik()
{
    const delkaStrany = Number(document.getElementById("delkaStrany").value);
    const sirkaStrany = Number(document.getElementById("sirkaStrany").value);
    const plochaObdelniku = delkaStrany * sirkaStrany;
    const obvodObdelniku = 2 * delkaStrany + 2 * sirkaStrany;
    const uhloprickaObdelniku = Math.sqrt(delkaStrany ** 2 + sirkaStrany ** 2);
    document.getElementById("plochaObdelniku").textContent = plochaObdelniku;
    document.getElementById("obvodObdelniku").textContent = obvodObdelniku;
    document.getElementById("uhloprickaObdelniku").textContent = uhloprickaObdelniku;
}
function vypocitatKruh()
{
    const polomer = Number(document.getElementById("polomer").value);
    const plochaKruhu = 3.14159 * polomer ** 2;
    const delkaKruhu = 2 * 3.14159 * polomer;
    const prumerKruhu = 2 * polomer;
    document.getElementById("plochaKruhu").textContent = plochaKruhu;
    document.getElementById("delkaKruhu").textContent = delkaKruhu;
    document.getElementById("prumerKruhu").textContent = prumerKruhu;
}
function vypocitatLichobeznik()
{
    const delkaVetsiZakladny = Number(document.getElementById("delkaVetsiZakladny").value);
    const delkaMensiZakladny = Number(document.getElementById("delkaMensiZakladny").value);
    const delkaRamena = Number(document.getElementById("delkaRamena").value);
    const m = (delkaVetsiZakladny + delkaMensiZakladny) / 2;
    const h = Math.sqrt(delkaRamena ** 2 - ((delkaVetsiZakladny - delkaMensiZakladny) / 2) ** 2);
    const plochaLichobezniku = m * h;
    const obvodLichobezniku = delkaVetsiZakladny + delkaMensiZakladny + delkaRamena * 2;
    document.getElementById("plochaLichobezniku").textContent = plochaLichobezniku;
    document.getElementById("obvodLichobezniku").textContent = obvodLichobezniku;
}
function vypocitatRovnobeznik()
{
    const delkaPrvniStrany = Number(document.getElementById("delkaPrvniStrany").value);
    const delkaDruheStrany = Number(document.getElementById("delkaDruheStrany").value);
    const uhelMeziStranami = Number(document.getElementById("uhelMeziStranami").value);
    const plochaRovnobezniku = delkaPrvniStrany * delkaDruheStrany * Math.sin(uhelMeziStranami);
    const obvodRovnobezniku = delkaPrvniStrany * 2 + delkaDruheStrany * 2;
    const prvniUhloprickaRovnobezniku = Math.sqrt(delkaPrvniStrany ** 2 + delkaDruheStrany ** 2 + 2 * delkaPrvniStrany * delkaDruheStrany * Math.cos(uhelMeziStranami));
    const druhaUhloprickaRovnobezniku = Math.sqrt(delkaPrvniStrany ** 2 + delkaDruheStrany ** 2 - 2 * delkaPrvniStrany * delkaDruheStrany * Math.cos(uhelMeziStranami));
    document.getElementById("plochaRovnobezniku").textContent = plochaRovnobezniku;
    document.getElementById("obvodRovnobezniku").textContent = obvodRovnobezniku;
    document.getElementById("prvniUhloprickaRovnobezniku").textContent = prvniUhloprickaRovnobezniku;
    document.getElementById("druhaUhloprickaRovnobezniku").textContent = druhaUhloprickaRovnobezniku;
}
function vypocitatKosoctverec()
{
    const delkaStrany = Number(document.getElementById("delkaStrany").value);
    const uhelMeziStranami = Number(document.getElementById("uhelMeziStranami").value);
    const plochaKosoctverce = delkaStrany ** 2 * Math.sin(uhelMeziStranami);
    const obvodKosoctverce = 4 * delkaStrany;
    const prvniUhloprickaKosoctverce = 2 * delkaStrany * Math.sin(uhelMeziStranami / 2);
    const druhaUhloprickaKosoctverce = 2 * delkaStrany * Math.cos(uhelMeziStranami / 2);
    document.getElementById("plochaKosoctverce").textContent = plochaKosoctverce;
    document.getElementById("obvodKosoctverce").textContent = obvodKosoctverce;
    document.getElementById("prvniUhloprickaKosoctverce").textContent = prvniUhloprickaKosoctverce;
    document.getElementById("druhaUhloprickaKosoctverce").textContent = druhaUhloprickaKosoctverce;
}
function vypocitatPravidelnyMnohouhelnik()
{
    const delkaStrany = Number(document.getElementById("delkaStrany").value);
    const plochaPravidelnehoMnohouhelniku = (5 * delkaStrany ** 2) / (4 * Math.tan(0.62832));
    const obvodPravidelnehoMnohouhelniku = 5 * delkaStrany;
    const R = delkaStrany / (2 * Math.sin(0.62832));
    const prvniUhloprickaPravidelnehoMnohouhelniku = 2 * R * Math.sin(0.62832);
    const druhaUhloprickaPravidelnehoMnohouhelniku = 2 * R * Math.sin(1.2566);
    document.getElementById("plochaPravidelnehoMnohouhelniku").textContent = plochaPravidelnehoMnohouhelniku;
    document.getElementById("obvodPravidelnehoMnohouhelniku").textContent = obvodPravidelnehoMnohouhelniku;
    document.getElementById("prvniUhloprickaPravidelnehoMnohouhelniku").textContent = prvniUhloprickaPravidelnehoMnohouhelniku;
    document.getElementById("druhaUhloprickaPravidelnehoMnohouhelniku").textContent = druhaUhloprickaPravidelnehoMnohouhelniku;
}

function vypocitatKrychle()
{
    const delkaHrany = Number(document.getElementById("delkaHrany").value);
    const povrchKrychle = 6 * delkaHrany ** 2;
    const objemKrychle = delkaHrany ** 3;
    const prostorovaUhloprickaKrychle = delkaHrany * Math.sqrt(3); 
    document.getElementById("povrchKrychle").textContent = povrchKrychle;
    document.getElementById("objemKrychle").textContent = objemKrychle;
    document.getElementById("prostorovaUhloprickaKrychle").textContent = prostorovaUhloprickaKrychle;
}
function vypocitatObdelnikovyRovnobeznosten()
{
    const delkaHrany = Number(document.getElementById("delkaHrany").value);
    const sirkaHrany = Number(document.getElementById("sirkaHrany").value);
    const vyskaHrany = Number(document.getElementById("vyskaHrany").value);
    const povrchObdelnikovehoRovnobeznostenu = 2 * (delkaHrany * sirkaHrany + delkaHrany * vyskaHrany + sirkaHrany * vyskaHrany);
    const objemObdelnikovehoRovnobeznostenu = delkaHrany * sirkaHrany * vyskaHrany;
    const prostorovaUhloprickaObdelnikovehoRovnobeznostenu = Math.sqrt(delkaHrany ** 2 + sirkaHrany ** 2 + vyskaHrany ** 2);
    document.getElementById("povrchObdelnikovehoRovnobeznostenu").textContent = povrchObdelnikovehoRovnobeznostenu;
    document.getElementById("objemObdelnikovehoRovnobeznostenu").textContent = objemObdelnikovehoRovnobeznostenu;
    document.getElementById("prostorovaUhloprickaObdelnikovehoRovnobeznostenu").textContent = prostorovaUhloprickaObdelnikovehoRovnobeznostenu;
}
function vypocitatValec()
{
    const polomerZakladny = Number(document.getElementById("polomerZakladny").value);
    const vyska = Number(document.getElementById("vyska").value);
    const povrchValce = 2 * 3.14159 * polomerZakladny * (polomerZakladny + vyska);
    const objemValce = 3.14159 * polomerZakladny ** 2 * vyska;
    const d = 2 * polomerZakladny;
    const uhloprickaAxialnihoRezuValce = Math.sqrt(d ** 2 + vyska ** 2);
    document.getElementById("povrchValce").textContent = povrchValce;
    document.getElementById("objemValce").textContent = objemValce;
    document.getElementById("uhloprickaAxialnihoRezuValce").textContent = uhloprickaAxialnihoRezuValce;
}
function vypocitatKuzel()
{
    const polomerZakladny = Number(document.getElementById("polomerZakladny").value);
    const vyska = Number(document.getElementById("vyska").value);
    const l = Math.sqrt(polomerZakladny ** 2 + vyska ** 2);
    const povrchKuzele = 3.14159 * polomerZakladny * (polomerZakladny + l);
    const objemKuzele = (3.14159 * polomerZakladny ** 2 * vyska) / 2;
    document.getElementById("povrchKuzele").textContent = povrchKuzele;
    document.getElementById("objemKuzele").textContent = objemKuzele;
}
function vypocitatKoule()
{
    const polomer = Number(document.getElementById("polomer").value);
    const povrchKoule = 4 * 3.14159 * polomer ** 2;
    const objemKoule = (4 * 3.14159 * polomer ** 3) / 3;
    const prumerKoule = 2 * polomer;
    document.getElementById("povrchKoule").textContent = povrchKoule;
    document.getElementById("objemKoule").textContent = objemKoule;
    document.getElementById("prumerKoule").textContent = prumerKoule;
}
function vypocitatJehlan()
{
    const delkaZakladniStrany = Number(document.getElementById("delkaZakladniStrany").value);
    const vyska = Number(document.getElementById("vyska").value);
    const S0 = (delkaZakladniStrany ** 2 * Math.sqrt(3)) / 4;
    const l = Math.sqrt(vyska ** 2 + ((delkaZakladniStrany * Math.sqrt(3)) / 6) ** 2);
    const Sb = (3 * delkaZakladniStrany * l) / 2;
    const povrchJehlanu = S0 + Sb;
    const objemJehlanu = (S0 * vyska) / 3;
    document.getElementById("povrchJehlanu").textContent = povrchJehlanu;
    document.getElementById("objemJehlanu").textContent = objemJehlanu;
}
function vypocitatHranol()
{
    const delkaZakladniStrany = Number(document.getElementById("delkaZakladniStrany").value);
    const vyska = Number(document.getElementById("vyska").value);
    const S0 = (delkaZakladniStrany ** 2 * Math.sqrt(3)) / 4;
    const Sb = 3 * delkaZakladniStrany * vyska;
    const povrchHranolu = 2 * S0 + Sb;
    const objemHranolu = S0 * vyska;
    document.getElementById("povrchHranolu").textContent = povrchHranolu;
    document.getElementById("objemHranolu").textContent = objemHranolu;
}