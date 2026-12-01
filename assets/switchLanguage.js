addEventListener("DOMContentLoaded", (event) => { 
    const balisesANG=document.getElementsByClassName("ang");
    const balisesFR=document.getElementsByClassName("fr");
    const elem = document.getElementById("switch-button");

    toggleElements(balisesANG);
    
    elem.addEventListener("click", (event) => {
        toggleElements(balisesANG);
        toggleElements(balisesFR);
    });
})

function toggleElements(elements) {
    Array.from(elements).forEach((element) => {
        element.classList.toggle('hidden');
    });
}