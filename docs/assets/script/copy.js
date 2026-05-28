function copyText(id, btn = null) {
  const text = document.getElementById(id).innerText;

  navigator.clipboard.writeText(text).then(() => {
    if (btn) {
      const originalText = btn.innerText;
      btn.innerText = "کپی شد!";
      btn.classList.add("copied");

      setTimeout(() => {
        btn.innerText = originalText;
        btn.classList.remove("copied");
      }, 1800);
    }
  });
}

function copyBlock(button) {
  const code = button.parentElement.querySelector("code").innerText;
  const originalText = button.innerText;

  navigator.clipboard.writeText(code).then(() => {
    button.innerText = "کپی شد!";
    button.classList.add("copied");

    setTimeout(() => {
      button.innerText = originalText;
      button.classList.remove("copied");
    }, 1800);
  });
}
