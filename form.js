// Rezervasyon formu ve kasa ekranı: canlı ücret. Kasada ayrıca klavye kısayolları.
// Ücret burada hesaplanmaz; ucret.php'ye sorulur. Kural tek yerde kalır.
const form = document.getElementById("kiralama");
const el = (id) => document.getElementById(id);
const secili = (ad) => form.querySelector(`input[name=${ad}]:checked`);
const tl = (n) => n.toLocaleString("tr-TR") + " TL";
let istekNo = 0;

function birimleriAyarla() {
  // Kaskın yalnız günlük fiyatı var: olmayan süre türlerini kapat
  const olanlar = secili("ekipman").dataset.birimler.split(" ");
  form.querySelectorAll("input[name=birim]").forEach((r) => (r.disabled = !olanlar.includes(r.value)));
  if (!secili("birim") || secili("birim").disabled) form.querySelector(`input[value=${olanlar[0]}]`).checked = true;
  const birim = secili("birim");
  el("sure").max = birim.dataset.enFazla;
  if (+el("sure").value > +el("sure").max) el("sure").value = el("sure").max;
  el("sure-birim").textContent = birim.dataset.ad;
}

async function guncelle() {
  birimleriAyarla();
  const no = ++istekNo;
  const dugme = form.querySelector(".kaydet");
  const goster = (id, metin) => { el(id).textContent = metin; };

  if (!el("sure").checkValidity() || !el("adet").checkValidity()) {
    goster("toplam", "–");
    goster("ozet", `Süre 1-${el("sure").max}, adet 1-${el("adet").max} arasında olmalı`);
    el("indirim-satiri").hidden = el("not").hidden = true;
    dugme.disabled = true;
    return;
  }
  dugme.disabled = false;

  const adet = +el("adet").value;
  const ad = secili("ekipman").parentElement.querySelector("b").textContent;
  goster("ozet", `${adet > 1 ? adet + " × " : ""}${ad}, ${+el("sure").value} ${secili("birim").dataset.ad}`);

  try {
    const cevap = await fetch("ucret.php?" + new URLSearchParams(new FormData(form)));
    if (!cevap.ok) throw new Error(cevap.status);
    const u = await cevap.json();
    if (no !== istekNo) return; // bu arada yeni seçim yapıldı, eski cevabı atla
    goster("toplam", tl(u.toplam));
    goster("ara-toplam", tl(u.araToplam));
    goster("indirim", "−" + tl(u.indirim));
    el("indirim-satiri").hidden = !u.indirim;
    goster("not", u.tavan ? "Günlük fiyat uygulandı: saatlik ücret günlüğü geçmez."
                : u.haftaUcuz ? "1 haftalık kiralama daha ucuz." : "");
    el("not").hidden = !u.tavan && !u.haftaUcuz;
  } catch {
    if (no !== istekNo) return;
    goster("toplam", "–");
    el("indirim-satiri").hidden = true;
    goster("not", "Ücret alınamadı. Bağlantıyı kontrol edin.");
    el("not").hidden = false;
  }
}

function adimla(id, adim) {
  const kutu = el(id);
  kutu.value = Math.min(+kutu.max, Math.max(1, (parseInt(kutu.value, 10) || 0) + adim));
  guncelle();
}

form.addEventListener("input", guncelle);
form.querySelectorAll("[data-adim]").forEach((d) =>
  d.addEventListener("click", () => adimla(d.dataset.hedef, +d.dataset.adim)));

if ("kisayol" in form.dataset) document.addEventListener("keydown", (e) => {
  if (e.ctrlKey || e.metaKey || e.altKey || e.target.closest("a, .liste")) return;
  if (e.key === "Enter") {
    e.preventDefault();
    if (!e.repeat) form.requestSubmit();
    return;
  }
  if (e.target.type === "number") return; // kutuya sayı yazılıyor
  const tus = e.key.toLowerCase();
  if (tus === "c") {
    form.querySelector("input[name=cocuk]:not(:checked)").checked = true;
    return guncelle();
  }
  if (tus === "+" || tus === "-") return adimla("sure", tus === "+" ? 1 : -1);
  const secenek = form.querySelector(`[data-tus="${CSS.escape(tus)}"]:not(:disabled)`);
  if (secenek) { secenek.checked = true; guncelle(); }
});

// Eldivenle çift basınca iki kayıt oluşmasın
let gonderildi = false;
form.addEventListener("submit", (e) => {
  if (gonderildi) return e.preventDefault();
  gonderildi = true;
});
window.addEventListener("pageshow", () => { gonderildi = false; guncelle(); });
