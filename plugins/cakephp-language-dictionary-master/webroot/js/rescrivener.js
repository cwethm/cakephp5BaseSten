/** /
/* programatically apply custom keyboard layout mapings
/*
/**/		
var phoneme;
	
function rescrivener() {
phoneme = document.qsearchform.search_q.value;

    phoneme = phoneme.replace(/a/g,  "אַ");
    phoneme = phoneme.replace(/o/g,  "אָ");
    phoneme = phoneme.replace(/u/g,  "ו");
    phoneme = phoneme.replace(/v/g,  "װ");
    phoneme = phoneme.replace(/[yi]/g,  "י");
    phoneme = phoneme.replace(/A/g,  "ײַ");
    phoneme = phoneme.replace(/E/g,  "ײ");
    phoneme = phoneme.replace(/O/g,  "ױ");
    phoneme = phoneme.replace(/b/g,  "ב");
    phoneme = phoneme.replace(/V/g,  "בֿ");
    phoneme = phoneme.replace(/g/g,  "ג");
    phoneme = phoneme.replace(/d/g,  "ד");
    phoneme = phoneme.replace(/h/g,  "ה");
    phoneme = phoneme.replace(/z/g,  "ז");
    phoneme = phoneme.replace(/[Hx]/g,  "ח");
    phoneme = phoneme.replace(/K/g,  "כּ");
    phoneme = phoneme.replace(/q/g,  "כ");
    phoneme = phoneme.replace(/l/g,  "ל");
    phoneme = phoneme.replace(/m/g,  "מ");
    phoneme = phoneme.replace(/n/g,  "נ");
    phoneme = phoneme.replace(/s/g,  "ס");
    phoneme = phoneme.replace(/e/g,  "ע");
    phoneme = phoneme.replace(/p/g,  "פּ");
    phoneme = phoneme.replace(/f/g,  "פֿ");
    phoneme = phoneme.replace(/k/g,  "ק");
    phoneme = phoneme.replace(/r/g,  "ר");
    phoneme = phoneme.replace(/w/g,  "צ");
    phoneme = phoneme.replace(/c/g,  "ש");
    phoneme = phoneme.replace(/ç/g,  "שׂ");
    phoneme = phoneme.replace(/t/g,  "ט");
    phoneme = phoneme.replace(/T/g,  "תּ");
    phoneme = phoneme.replace(/S/g,  "ת");
    phoneme = phoneme.replace(/j/g,  "זש");
startPos = document.qsearchform.search_q.selectionStart;
endPos = document.qsearchform.search_q.selectionEnd;

beforeLen = document.qsearchform.search_q.value.length;
afterLen = phoneme.length;
adjustment = afterLen - beforeLen;

document.qsearchform.search_q.value = phoneme;

document.qsearchform.search_q.selectionStart = startPos + adjustment;
document.qsearchform.search_q.selectionEnd = endPos + adjustment;

var obj = document.qsearchform.search_q;
obj.focus();
obj.scrollTop = obj.scrollHeight;
}
