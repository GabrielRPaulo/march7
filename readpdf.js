const fs = require('fs');
const pdf = require('pdf-parse');

let dataBuffer = fs.readFileSync('C:/Users/gabri/OneDrive/Anexos/Desktop/ENTREGAVEIS SITE MARCH7/ENTREGÁVEL SITE MARCH7.pdf');

pdf(dataBuffer).then(function(data) {
    console.log(data.text);
}).catch(console.error);
