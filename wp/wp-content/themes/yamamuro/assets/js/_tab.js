// タブを初期化する関数
export function tab() {
  // .js-tab-listsクラスを持つ要素（タブグループ）を全て取得
  const tabGroups = document.querySelectorAll(".js-tab-lists");
  if (!tabGroups.length) return;

  // タブグループを初期化する関数
  const initializeTabGroup = (tabGroup) => {
    // タブグループ内の[role=tab]要素（タブ）を配列に変換
    const tabs = Array.from(tabGroup.querySelectorAll("[role=tab]"));
    // 各タブに対応するタブパネルのIDを取得し、要素を取得
    const tabPanels = tabs.map((tab) => document.getElementById(tab.getAttribute("aria-controls")));

    // 各タブに対して初期化処理を実行
    tabs.forEach((tab, index) => {
      // 最初のタブ以外はタブインデックスを-1に設定
      tab.tabIndex = index === 0 ? 0 : -1;
      // aria-selected属性を初期値のfalseに設定
      tab.setAttribute("aria-selected", "false");
      // キーダウンイベントのリスナーを追加
      tab.addEventListener("keydown", (event) => handleTabKeyDown(event, tabs, tabPanels));
      // クリックイベントのリスナーを追加
      tab.addEventListener("click", (event) => handleTabClick(event, tabs, tabPanels));
    });

    // 最初のタブを選択状態に設定
    setSelectedTab(tabs[0], false, tabs, tabPanels);
  };

  const setSelectedTab = (currentTab, setFocus, tabs, tabPanels) => {
    tabs.forEach((tab, index) => {
      const isSelected = tab === currentTab;
      tab.setAttribute("aria-selected", isSelected.toString());
      tab.tabIndex = isSelected ? 0 : -1;
      tabPanels[index].setAttribute("aria-hidden", (!isSelected).toString());
      tabPanels[index].tabIndex = isSelected ? 0 : -1; // 選択されたパネルにはtabindex="0"を設定し、非選択のパネルにはtabindex="-1"を設定

      if (isSelected && setFocus) {
        tab.focus();
      }
    });
  };

  // キーに対応するアクション
  const KEY_ACTIONS = {
    ArrowLeft: (currentTab, tabs, tabPanels) => selectAdjacentTab(currentTab, tabs, tabPanels, -1),
    ArrowRight: (currentTab, tabs, tabPanels) => selectAdjacentTab(currentTab, tabs, tabPanels, 1),
    Home: (currentTab, tabs, tabPanels) => setSelectedTab(tabs[0], true, tabs, tabPanels),
    End: (currentTab, tabs, tabPanels) => setSelectedTab(tabs[tabs.length - 1], true, tabs, tabPanels),
  };

  // タブのキーダウンイベントを処理する関数
  const handleTabKeyDown = (event, tabs, tabPanels) => {
    // キーに対応するアクションを取得
    const action = KEY_ACTIONS[event.key];
    if (action) {
      // アクションを実行
      action(event.currentTarget, tabs, tabPanels);
      // イベントの伝播を停止し、デフォルトの動作をキャンセル
      event.stopPropagation();
      event.preventDefault();
    }
  };

  // 隣接するタブを選択状態に設定する関数
  const selectAdjacentTab = (currentTab, tabs, tabPanels, offset) => {
    // 現在のタブのインデックスを取得
    const currentIndex = tabs.indexOf(currentTab);
    // 新しいインデックスを計算（タブの最後まで行ったら最初に戻る）
    const newIndex = (currentIndex + offset + tabs.length) % tabs.length;
    // 新しいタブを選択状態に設定
    setSelectedTab(tabs[newIndex], true, tabs, tabPanels);
  };

  // タブのクリックイベントを処理する関数
  const handleTabClick = (event, tabs, tabPanels) => {
    // クリックされたタブを選択状態に設定
    setSelectedTab(event.currentTarget, true, tabs, tabPanels);
  };

  // 各タブグループに対して初期化処理を実行
  tabGroups.forEach(initializeTabGroup);
}
