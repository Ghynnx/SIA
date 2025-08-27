const qrCodeDiv = document.getElementById('qr-code');
const generateBtn = document.getElementById('generate-btn');
const idNumberInput = document.getElementById('id-number');

const qrCode = new QRCode(qrCodeDiv, {
  width: 150,
  height: 150,
});

generateBtn.addEventListener('click', function() {
  const idNumber = idNumberInput.value.trim();
  const data = idNumber;
  qrCode.makeCode(JSON.stringify(data));
});

function show(){
  var x = document.getElementById("download-btn");
  if (x.style.display === "none") {
    x.style.display = "block";
  } else {
    x.style.display = "none";
  }
}

document.getElementById('download-btn').addEventListener('click', function() {
  var qrCodeImage = document.querySelector('#qr-code img');
  var canvas = document.createElement('canvas');
  var context = canvas.getContext('2d')
  canvas.width = qrCodeImage.width;
  canvas.height = qrCodeImage.height;
  context.fillStyle = '#ffffff';
  context.fillRect(0, 0, canvas.width, canvas.height);
  context.drawImage(qrCodeImage, 0, 0);
  var jpgImageData = canvas.toDataURL('image/jpeg', 1.0);
  var downloadLink = document.createElement('a');
  downloadLink.href = jpgImageData;
  downloadLink.download = 'qr-code.jpg';
  downloadLink.click();
});