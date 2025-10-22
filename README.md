# Php compo

wordpress使っていない時に、共通パーツをphpでインクルードします。
コンパイルはpreprosで行います。

## 案件シート

## 🚀 localセットアップ
1. 案件フォルダーをpreprosにdrag&drop

## 注意点
1. jsは自動的にwatchしていないため、「Process Automatically」をオンに
scssは自動的
2. jsファイルにimportすれば、「Bundle Imports and Requires」をオンに
3. css基本的に、remの使用

## 画像について
npm run img というcommandを実行すると、src/imagesから、assets/imagesへoptimizeします。(+webpのコピー)

## prepros基本設定
### output
/src/ から　/assets/ へ
### js
Babel, minify
### scss
minify, prefix

## Git ignore
assets/images/*
assets/videos/*
node_modules etc.

