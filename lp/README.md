# 教室別LP 量産手順（六甲版が型）

## しくみ（たとえ話）
LPは「はめ込み式の看板」。枠（デザイン）は共通で、中の差し込み紙（教室情報）だけ替えれば別教室の看板になる。

```
rokko/
 ├ index.html   ← 中の「SCHOOL = {...}」だけ書き換える
 └ img/         ← 教室の写真を同じ名前で入れ替える
```

## 書き換える場所（index.html の SCHOOL）
教室名／住所／電話／申込フォームURL(schoolinquiry/番号)／説明会日程(events)／実績(proof・stories)／開講クラス／講師名・写真・一言

- 説明会日程が確定したら events を書き換え、eventsTentative を false にする（検索用の説明会データも自動で出る）
- 実績が少ない教室は proof・stories に「全国の生徒実績（公式サイト掲載）」を入れる

## 近畿の教室一覧（公式サイトより）
| 教室 | 詳細ページ |
|---|---|
| 直営校六甲教室 | schoolopendetail/rokko |
| アイオライトAro北田辺駅前校／淡路洲本校 | schoolopendetail/ioliteAro |
| 明石魚住教室 | schoolopendetail/akashiuozumi |
| オンライン神戸北オリーブ教室 | schoolopendetail/takamatsuritsurin |
| 栗東高野 Kazunkey's English House 教室 | schoolopendetail/rittotakano |
| オンライン大阪和泉中央教室 | schoolopendetail/osakaizumichuo |
| 長浜校 | schoolopendetail/nagahama |
（近畿以外の教室は未取得）

## 全教室共通のブロック（COMMON）※2026-12-12 社内コメント反映
サービス名入りファーストビュー／説明会で話す内容(SCHOOL.talk)／問い合わせメール／CEOキッズアカデミーとは／物差し比較／受講生・保護者の声（要約6件）／全国受講生の挑戦／メディア掲載／カリキュラム／料金／FAQ10問。
→ 教室ごとに書き換えるのは SCHOOL だけ。COMMON は全教室で自動的に同じものが出る。
