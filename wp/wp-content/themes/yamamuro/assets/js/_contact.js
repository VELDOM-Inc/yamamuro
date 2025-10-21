// 定数定義
const SELECTORS = {
  form: ".wpcf7-form",
  inputForm: ".p-form",
  confirmArea: ".p-form-confirm",
  thanksArea: ".p-form-thanks",
  confirmButton: ".c-button03__text",
  backButton: ".c-link__text",
  mainElement: ".l-main",
  stepItem: ".p-contact-detail__stepItem",
  errorTip: ".wpcf7-not-valid-tip",
  submitButton: ".wpcf7-submit",
  formSection: "#form"
};

const CLASSES = {
  hideError: "hide_error_message",
  isShow: "is-show",
  isConfirm: "is-confirm",
  isComplete: "is-complete",
  isActive: "is-active"
};

const FIELD_NAMES = {
  inquiryContent: "inquiry-content[]",
  privacyAgreement: "privacy-agreement[]"
};

// バリデーション用正規表現
const VALIDATION_PATTERNS = {
  // 電話番号: 数字のみ（桁数制限なし）
  phone: /^[0-9]+$/,
  // 郵便番号: 7桁の数字のみ（ハイフンなし）
  postalCode: /^[0-9]{7}$/,
  // フリガナ: カタカナ、スペースのみ許可
  furigana: /^[ァ-ヶー\s]+$/,
  // メールアドレス: 基本的な形式チェック
  email: /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/
};

export function contact() {
  // 即時実行とDOMContentLoadedの両方で初期化
  initForm();
  document.addEventListener("DOMContentLoaded", initForm);

  function initForm() {
    const form = document.querySelector(SELECTORS.form);
    if (!form) return;

    // スタイルの初期化
    initializeStyles(form);

    // DOM要素の取得
    const elements = getFormElements(form);
    if (!elements) return;

    // イベントハンドラーの設定
    setupEventHandlers(form, elements);

    // 初期状態の設定
    initializeFormState(form, elements);
  }
}


// スタイルの初期化
function initializeStyles(form) {
  const style = document.createElement("style");
  style.textContent = `
    .${CLASSES.hideError} .${SELECTORS.errorTip.substring(1)} {
      display: none !important;
    }
  `;
  document.head.appendChild(style);
  form.classList.add(CLASSES.hideError);
}

// フォーム要素の取得
function getFormElements(form) {
  const inputForm = form.querySelector(SELECTORS.inputForm);
  const confirmArea = form.querySelector(SELECTORS.confirmArea);
  const thanksArea = form.querySelector(SELECTORS.thanksArea);
  const confirmButton = form.querySelector(SELECTORS.confirmButton);
  const backButton = form.querySelector(SELECTORS.backButton);

  if (!inputForm || !confirmArea || !thanksArea) {
    return null;
  }

  return {
    inputForm,
    confirmArea,
    thanksArea,
    confirmButton,
    backButton,
    requiredInputs: form.querySelectorAll(
      `[aria-required="true"], input[name="${FIELD_NAMES.inquiryContent}"], input[name="${FIELD_NAMES.privacyAgreement}"]`
    )
  };
}

// イベントハンドラーの設定
function setupEventHandlers(form, elements) {
  const { confirmButton, backButton, requiredInputs } = elements;

  // 確認ボタンのイベント
  if (confirmButton) {
    confirmButton.addEventListener("click", () => handleConfirmClick(elements));
  }

  // 戻るボタンのイベント
  if (backButton) {
    backButton.addEventListener("click", () => handleBackClick(elements));
  }

  // フォーム入力の変更イベント
  setupInputChangeHandlers(form, elements);

  // チェックボックスのエラー非表示
  setupCheckboxErrorHandlers(form);

  // 必須項目の監視
  requiredInputs.forEach((input) => {
    input.addEventListener("input", () => checkRequiredFields(form, elements));
    input.addEventListener("change", () => checkRequiredFields(form, elements));
  });

  // Contact Form 7のイベント
  setupCF7Events(form, elements);
  
  // エンターキーでの送信を防ぐ
  setupEnterKeyPrevention(form, elements);
}

// 入力変更ハンドラーの設定
function setupInputChangeHandlers(form, elements) {
  const formInputs = form.querySelectorAll("input, select, textarea");
  
  formInputs.forEach((input) => {
    input.addEventListener("change", function() {
      updateConfirmationDisplay(form, this);
      checkRequiredFields(form, elements);
    });


    // 初期値の反映
    if (input.value) {
      input.dispatchEvent(new Event("change"));
    }
    
  });
}

// 確認画面への値反映
function updateConfirmationDisplay(form, input) {
  const value = input.value;
  const type = input.getAttribute("type");
  const name = input.getAttribute("name");

  if (!name) return;

  if (type === "radio" && input.checked) {
    updateConfirmElement(form, name, value);
  } else if (type === "checkbox") {
    updateCheckboxConfirm(form, name);
  } else {
    updateConfirmElement(form, name, value);
  }
}

// 確認要素の更新
function updateConfirmElement(form, name, value) {
  const confirmElement = form.querySelector(`.confirm_${name}`);
  if (confirmElement) {
    confirmElement.textContent = value;
  }
}

// チェックボックスの確認画面更新
function updateCheckboxConfirm(form, name) {
  const confirmName = name.replace(/\[\]$/, "");
  const confirmElement = form.querySelector(`.confirm_${confirmName}`);
  
  if (confirmElement) {
    const checkedBoxes = form.querySelectorAll(`input[name="${name}"]:checked`);
    const values = Array.from(checkedBoxes).map(cb => cb.value);
    confirmElement.textContent = values.join("、");
  }
}

// 必須項目のチェック
function checkRequiredFields(form, elements) {
  const { confirmButton, requiredInputs } = elements;
  let isValid = true;

  // プライバシーチェックボックスの確認
  const privacyChecked = form.querySelector(`input[name="${FIELD_NAMES.privacyAgreement}"]:checked`);
  if (!privacyChecked) {
    isValid = false;
  }

  // その他の必須項目
  requiredInputs.forEach((input) => {
    const type = input.getAttribute("type");
    const name = input.getAttribute("name");

    // 特定のフィールドはスキップ
    if (name === FIELD_NAMES.inquiryContent || name === FIELD_NAMES.privacyAgreement) {
      return;
    }

    if (!isFieldValid(form, input, type, name)) {
      isValid = false;
    }
  });

  if (confirmButton) {
    confirmButton.disabled = !isValid;
  }
}

// フィールドの有効性チェック
function isFieldValid(form, input, type, name) {
  if (type === "checkbox") {
    return input.checked;
  } else if (type === "radio") {
    return !!form.querySelector(`input[name="${name}"]:checked`);
  } else {
    // 必須項目の場合は値があるかどうかのみチェック
    // フォーマットのバリデーションは確認ボタン押下時に行う
    return input.value !== "";
  }
}

// 確認ボタンクリック処理
function handleConfirmClick(elements) {
  const { inputForm, confirmArea, thanksArea } = elements;
  const form = inputForm.closest(SELECTORS.form);
  
  // バリデーションを実行
  const validationResult = validateAllFields(form);
  
  if (!validationResult.isValid) {
    // エラーがある場合は、エラーメッセージを表示して処理を中断
    form.classList.remove(CLASSES.hideError);
    
    // 最初のエラーフィールドにフォーカス
    const firstErrorField = form.querySelector('.wpcf7-not-valid');
    if (firstErrorField) {
      firstErrorField.focus();
      firstErrorField.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    
    return;
  }

  // 画面切り替え
  inputForm.style.display = "none";
  confirmArea.style.display = "block";
  confirmArea.classList.add(CLASSES.isShow);
  thanksArea.style.display = "none";

  // クラスの更新
  updateMainClasses(CLASSES.isConfirm);

  // ステップインジケーターの更新
  updateStepIndicator(1);

  // スクロール
  scrollToTop();
}

// 戻るボタンクリック処理
function handleBackClick(elements) {
  const { inputForm, confirmArea, thanksArea } = elements;
  const form = inputForm.closest(SELECTORS.form);

  // 画面切り替え
  inputForm.style.display = "block";
  confirmArea.style.display = "none";
  confirmArea.classList.remove(CLASSES.isShow);
  thanksArea.style.display = "none";

  // クラスの削除
  updateMainClasses(null);

  // ステップインジケーターのリセット
  resetStepIndicator();
  
  // エラー表示をクリア
  if (form) {
    form.classList.add(CLASSES.hideError);
    form.querySelectorAll('.wpcf7-not-valid').forEach(field => {
      field.classList.remove('wpcf7-not-valid');
      field.removeAttribute('aria-invalid');
    });
    form.querySelectorAll(SELECTORS.errorTip).forEach(errorTip => {
      errorTip.style.display = 'none';
    });
  }

  // フォームセクションへスクロール
  setTimeout(() => {
    const formSection = document.getElementById(SELECTORS.formSection.substring(1));
    if (formSection) {
      formSection.scrollIntoView({
        behavior: "smooth",
        block: "start"
      });
    }
  }, 100);
}

// メインタグのクラス更新
function updateMainClasses(activeClass) {
  const mainElement = document.querySelector(SELECTORS.mainElement);
  if (!mainElement) return;

  mainElement.classList.remove(CLASSES.isConfirm, CLASSES.isComplete);
  if (activeClass) {
    mainElement.classList.add(activeClass);
  }
}

// ステップインジケーターの更新
function updateStepIndicator(activeIndex) {
  const stepItems = document.querySelectorAll(SELECTORS.stepItem);
  if (stepItems.length > activeIndex) {
    stepItems[activeIndex].classList.add(CLASSES.isActive);
  }
}

// ステップインジケーターのリセット
function resetStepIndicator() {
  const stepItems = document.querySelectorAll(SELECTORS.stepItem);
  stepItems.forEach((item, index) => {
    if (index === 0) {
      item.classList.add(CLASSES.isActive);
    } else {
      item.classList.remove(CLASSES.isActive);
    }
  });
}

// ページトップへスクロール
function scrollToTop() {
  window.scrollTo({
    top: 0,
    behavior: "smooth"
  });
}

// チェックボックスのエラー処理
function setupCheckboxErrorHandlers(form) {
  const checkboxes = form.querySelectorAll('input[type="checkbox"]');
  checkboxes.forEach((checkbox) => {
    checkbox.addEventListener("change", function() {
      const errorMsg = this.parentElement.querySelector(SELECTORS.errorTip);
      if (errorMsg) {
        errorMsg.style.display = "none";
      }
    });
  });
}

// Contact Form 7のイベント設定
function setupCF7Events(form, elements) {
  // 送信完了時
  document.addEventListener("wpcf7mailsent", () => {
    handleFormSubmitComplete(elements);
  }, false);

  // 送信ボタンクリック時
  document.querySelectorAll(SELECTORS.submitButton).forEach((button) => {
    button.addEventListener("click", () => {
      form.classList.remove(CLASSES.hideError);
    });
  });
}

// フォーム送信完了処理
function handleFormSubmitComplete(elements) {
  const { inputForm, confirmArea, thanksArea } = elements;

  // 画面切り替え
  inputForm.style.display = "none";
  confirmArea.style.display = "none";
  thanksArea.style.display = "block";
  thanksArea.classList.add(CLASSES.isShow);

  // クラスの更新
  updateMainClasses(CLASSES.isComplete);

  // 全ステップをアクティブに
  const stepItems = document.querySelectorAll(SELECTORS.stepItem);
  stepItems.forEach(item => item.classList.add(CLASSES.isActive));

  // スクロール
  scrollToTop();
}

// 初期状態の設定
function initializeFormState(form, elements) {
  // チェックボックスの初期値を確認画面に反映
  const checkboxes = form.querySelectorAll('input[type="checkbox"]:checked');
  checkboxes.forEach((checkbox) => {
    updateCheckboxConfirm(form, checkbox.getAttribute("name"));
  });

  // 必須項目の初期チェック
  checkRequiredFields(form, elements);
}

// すべてのフィールドをバリデーション
function validateAllFields(form) {
  let isValid = true;
  const errors = [];
  
  // すべての入力フィールドを取得
  const inputs = form.querySelectorAll('input, select, textarea');
  
  inputs.forEach(input => {
    const type = input.getAttribute("type");
    const name = input.getAttribute("name") || "";
    const value = input.value;
    const isRequired = input.hasAttribute('aria-required') || input.required;
    
    // 必須項目のチェック
    if (isRequired && !value && type !== "checkbox" && type !== "radio") {
      isValid = false;
      showFieldError(input, "このフィールドは必須です。");
      return;
    }
    
    // 電話番号のバリデーション
    if (value && (type === "tel" || 
        name.includes("tel") || name.includes("phone") || name.includes("電話") ||
        name === "your-tel" || name === "your-phone")) {
      if (!VALIDATION_PATTERNS.phone.test(value)) {
        isValid = false;
        showFieldError(input, "電話番号は半角数字のみで入力してください（ハイフンなし）。");
      }
    }
    
    // 郵便番号のバリデーション
    else if (value && (name.includes("postal") || name.includes("zip") || name.includes("郵便") ||
               name === "your-postal" || name === "your-zip")) {
      if (!VALIDATION_PATTERNS.postalCode.test(value)) {
        isValid = false;
        showFieldError(input, "郵便番号は半角数字7桁で入力してください（ハイフンなし）。");
      }
    }
    
    // フリガナのバリデーション
    else if (value && (name.includes("furigana") || name.includes("kana") || name.includes("フリガナ") ||
               name === "your-furigana" || name === "your-kana")) {
      if (!VALIDATION_PATTERNS.furigana.test(value)) {
        isValid = false;
        showFieldError(input, "フリガナは全角カタカナで入力してください。");
      }
    }
    
    // メールアドレスのバリデーション
    else if (value && (type === "email" || 
               name.includes("email") || name.includes("mail") || name.includes("メール") ||
               name === "your-email" || name === "your-mail")) {
      if (!VALIDATION_PATTERNS.email.test(value)) {
        isValid = false;
        showFieldError(input, "メールアドレスの形式が正しくありません。");
      }
    }
  });
  
  return { isValid, errors };
}

// フィールドエラーを表示
function showFieldError(input, errorMessage) {
  // Contact Form 7のエラー表示要素を探す
  let errorTip = input.parentElement.querySelector(SELECTORS.errorTip);
  
  // 見つからない場合は、親要素をさらに探索
  if (!errorTip) {
    const wrapper = input.closest('.wpcf7-form-control-wrap');
    if (wrapper) {
      errorTip = wrapper.querySelector(SELECTORS.errorTip);
      
      // それでも見つからない場合は新しく作成
      if (!errorTip) {
        errorTip = document.createElement('span');
        errorTip.className = 'wpcf7-not-valid-tip';
        errorTip.setAttribute('aria-hidden', 'true');
        wrapper.appendChild(errorTip);
      }
    }
  }
  
  if (errorTip) {
    errorTip.textContent = errorMessage;
    errorTip.style.display = 'block';
    input.classList.add('wpcf7-not-valid');
    input.setAttribute('aria-invalid', 'true');
  }
}

// エンターキーでの送信を防ぐ
function setupEnterKeyPrevention(form, elements) {
  const { inputForm, confirmArea } = elements;
  
  // 入力画面でのエンターキー制御
  inputForm.addEventListener('keydown', function(e) {
    // エンターキーが押された場合
    if (e.key === 'Enter' || e.keyCode === 13) {
      // textareaでは改行を許可
      if (e.target.tagName.toLowerCase() === 'textarea') {
        return true;
      }
      
      // 確認画面が表示されていない場合は送信を防ぐ
      if (confirmArea.style.display === 'none' || !confirmArea.classList.contains(CLASSES.isShow)) {
        e.preventDefault();
        e.stopPropagation();
        
        // 確認ボタンが有効な場合は、確認ボタンをクリック
        const confirmButton = form.querySelector(SELECTORS.confirmButton);
        if (confirmButton && !confirmButton.disabled) {
          confirmButton.click();
        }
        
        return false;
      }
    }
  });
  
  // フォーム全体でのsubmitイベントを制御
  form.addEventListener('submit', function(e) {
    // 確認画面が表示されていない場合は送信を防ぐ
    if (confirmArea.style.display === 'none' || !confirmArea.classList.contains(CLASSES.isShow)) {
      e.preventDefault();
      e.stopPropagation();
      return false;
    }
  });
}

