// ===========================================
// お問い合わせフォームの動き
// ===========================================

const form = document.getElementById('contact');
const field = (name) => form.elements[name];

// ----- 1. 種別ごとの案内を表示 -----
const typeHints = {
  'ご利用中のサポート': 'ご利用中のコミュニティ名がわかれば、お問い合わせ内容にご記入ください。',
  '採用について': '募集中の職種は採用ページでもご確認いただけます。',
  'IR・株式について': '決算資料などはIR情報ページにも掲載しています。',
  '取材・広報について': '媒体名・掲載予定日・ご希望の取材内容をご記入ください。',
};
const typeHint = document.getElementById('typeHint');
field('type').addEventListener('change', () => {
  const text = typeHints[field('type').value];
  typeHint.textContent = text || '';
  typeHint.hidden = !text;
});

// ----- 2. 法人を選んだら会社名の欄を出す -----
const companyRow = document.getElementById('companyRow');
form.querySelectorAll('input[name="customer"]').forEach((radio) => {
  radio.addEventListener('change', () => {
    companyRow.hidden = radio.value !== '法人' || !radio.checked;
  });
});

// ----- 3. 文字数カウンター -----
const message = field('message');
const count = document.getElementById('count');
message.addEventListener('input', () => {
  count.textContent = message.value.length;
  count.parentElement.classList.toggle('over', message.value.length >= 2000);
});

// ----- 4. 同意しないと送信ボタンを押せない -----
const agree = document.getElementById('agree');
const submitBtn = document.getElementById('submitBtn');
const submitNote = document.getElementById('submitNote');
agree.addEventListener('change', () => {
  submitBtn.disabled = !agree.checked;
  submitNote.hidden = agree.checked;
});

// ----- 5. 送信前のチェック -----
function showError(name, msg) {
  const p = form.querySelector(`.error[data-for="${name}"]`);
  p.textContent = msg;
  p.closest('.row').classList.toggle('has-error', msg !== '');
}

const KANA = /^[ァ-ヶー　 ]+$/;              // 全角カタカナ
const MAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const TEL = /^0[0-9-]{9,12}$/;

function validate() {
  const v = (name) => field(name).value.trim();
  const checks = [
    ['type', v('type') === '' ? 'お問い合わせ種別を選択してください' : ''],
    ['company', !companyRow.hidden && v('company') === '' ? '会社名・団体名を入力してください' : ''],
    ['name', v('last_name') === '' || v('first_name') === '' ? '姓と名を入力してください' : ''],
    ['kana', !KANA.test(v('last_kana')) || !KANA.test(v('first_kana')) ? 'フリガナは全角カタカナで入力してください' : ''],
    ['mail', !MAIL.test(v('mail')) ? 'メールアドレスを正しく入力してください'
      : v('mail') !== v('mail_confirm') ? '確認用のメールアドレスが一致しません' : ''],
    ['tel', v('tel') !== '' && !TEL.test(v('tel')) ? '電話番号は半角数字とハイフンで入力してください' : ''],
    ['message', v('message') === '' ? 'お問い合わせ内容を入力してください' : ''],
  ];
  checks.forEach(([name, msg]) => showError(name, msg));
  return checks.every(([, msg]) => msg === '');
}

form.addEventListener('submit', (e) => {
  if (!validate()) {
    e.preventDefault(); // 送信を止める
    form.querySelector('.has-error').scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
});
