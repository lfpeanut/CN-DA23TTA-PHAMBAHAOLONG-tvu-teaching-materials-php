// Xác nhận trước khi xóa: <form data-confirm="Nội dung xác nhận">
document.addEventListener('submit', function (e) {
  var msg = e.target.getAttribute('data-confirm');
  if (msg && !window.confirm(msg)) {
    e.preventDefault();
  }
});

// Kiểm tra nhanh phía trình duyệt (máy chủ vẫn kiểm tra lại toàn bộ)
document.addEventListener('change', function (e) {
  var el = e.target;
  if (el.matches && el.matches('input[type=file][data-max]')) {
    var max = parseInt(el.getAttribute('data-max'), 10);
    if (el.files[0] && el.files[0].size > max) {
      window.alert('Tệp vượt quá dung lượng cho phép.');
      el.value = '';
    }
  }
});

// Nhóm <div data-can-mot-tep>: phải chọn ít nhất 1 trong các ô tệp bên trong thì trình duyệt mới cho bấm Lưu.
// Không dùng "required" cho từng ô được, vì khi đó người dùng phải chọn đủ cả hai.
(function () {
  var nhom = document.querySelector('[data-can-mot-tep]');
  if (!nhom) return;                               // trang khác, hoặc tài liệu đã có tệp
  var o = nhom.querySelectorAll('input[type=file]');
  var loai = document.getElementById('loai');
  function kiemTra() {
    var co = loai.value === 'sach_giay' ||         // sách giấy được miễn, đổi loại thì kiểm tra lại ngay
      Array.prototype.some.call(o, function (i) { return i.files.length > 0; });
    // chuỗi khác rỗng = ô chưa hợp lệ, trình duyệt tự hiện câu này khi bấm Lưu
    o[0].setCustomValidity(co ? '' : 'Hãy chọn ít nhất một tệp: slide bài giảng hoặc tệp nội dung.');
  }
  document.addEventListener('change', kiemTra);
  kiemTra();
})();

// Bỏ dấu tiếng Việt để gõ không dấu vẫn tìm được: "lap trinh" khớp "Lập trình"
function boDau(s) {
  // NFD tách "ậ" thành "a" + các dấu, sau đó xóa phần dấu; riêng "đ" phải đổi tay
  return s.normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/gi, 'd').toLowerCase();
}

// Mọi từ đang gõ đều phải có trong nội dung, thứ tự nào cũng được: "web thiet ke" hay "220236 web" đều khớp "220236 – Thiết kế Web"
function khopTu(noiDung, tuKhoa) {
  var nd = boDau(noiDung);
  return boDau(tuKhoa).split(/\s+/).every(function (tu) { return nd.indexOf(tu) !== -1; });
}

// Ô tìm trong bảng danh mục: <input data-filter-rows="#id-bang">, mỗi dòng cần tìm có data-tim="mã + tên"
document.querySelectorAll('[data-filter-rows]').forEach(function (input) {
  var dong = document.querySelectorAll(input.getAttribute('data-filter-rows') + ' tr[data-tim]');
  var dem = document.getElementById('dm-dem');
  function loc() {
    var con = 0;
    dong.forEach(function (tr) {
      tr.hidden = !khopTu(tr.getAttribute('data-tim'), input.value.trim());
      if (!tr.hidden) con++;
    });
    dem.textContent = con ? con + ' học phần' : 'Không có học phần phù hợp';
  }
  input.addEventListener('input', loc);
  loc();
});

// Danh sách ô đánh dấu dài (học phần): lọc theo chữ, và nếu khung có khai báo thì thêm
//   data-moi-trang="8"   chia trang, mỗi trang 8 mục
//   data-theo-khoa="#dv" chỉ hiện mục thuộc khoa đang chọn ở ô #dv
// Nếu ô tìm và khung cùng nằm trong <div class="combo"> thì gộp thành một ô: danh sách chỉ xổ xuống khi bấm vào ô hoặc gõ chữ.
// Mục bị ẩn vẫn nằm trong form, nên học phần đã tích ở trang khác vẫn được gửi lên khi bấm Lưu.
document.querySelectorAll('[data-filter-checks]').forEach(function (input) {
  var box = document.querySelector(input.getAttribute('data-filter-checks'));
  var muc = Array.prototype.slice.call(box.querySelectorAll('label'));
  var moiTrang = parseInt(box.getAttribute('data-moi-trang'), 10) || Infinity;
  var khoa = box.hasAttribute('data-theo-khoa') ? document.querySelector(box.getAttribute('data-theo-khoa')) : null;
  var trang = 1, soTrang = 1;

  // thanh chuyển trang, nằm ngay dưới khung
  var thanh = document.createElement('div'), truoc = document.createElement('button'),
      sau = document.createElement('button'), chu = document.createElement('span');
  thanh.className = 'checks-pager';
  truoc.type = sau.type = 'button';                // không ghi type thì nút trong form sẽ thành nút Lưu
  truoc.className = sau.className = 'btn ghost sm';
  truoc.textContent = '← Trước';
  sau.textContent = 'Sau →';
  chu.setAttribute('aria-live', 'polite');
  thanh.append(truoc, chu, sau);
  var combo = input.closest('.combo');
  if (combo) {
    combo.classList.add('co-js');                  // CSS chỉ giấu danh sách khi có lớp này, nên tắt JS vẫn chọn được môn
    box.append(thanh);                             // nút chuyển trang nằm trong danh sách xổ xuống
  } else {
    box.after(thanh);
  }
  function mo(co) {
    if (combo) combo.classList.toggle('mo', co);
  }

  function thuocKhoa(l) {
    if (!khoa || !khoa.value) return true;
    // Đơn vị không có học phần nào (như Thư viện) thì hiện tất cả, nếu không sẽ không chọn được môn
    var coMon = muc.some(function (m) { return m.getAttribute('data-dv').split(',').indexOf(khoa.value) !== -1; });
    return !coMon || l.getAttribute('data-dv').split(',').indexOf(khoa.value) !== -1;
  }
  function ve() {
    var dung = muc.filter(function (l) { return khopTu(l.textContent, input.value.trim()); });
    var khop = dung.filter(thuocKhoa);
    soTrang = Math.max(1, Math.ceil(khop.length / moiTrang));
    trang = Math.min(Math.max(trang, 1), soTrang);
    var dau = soTrang === 1 ? 0 : (trang - 1) * moiTrang;
    var hien = khop.slice(dau, dau + moiTrang);
    muc.forEach(function (l) { l.hidden = hien.indexOf(l) === -1; });
    chu.textContent = !khop.length ? 'Không có học phần phù hợp' + (dung.length ? ' trong khoa đang chọn (khoa khác có ' + dung.length + ')' : '')
      : (soTrang > 1 ? 'Trang ' + trang + '/' + soTrang + ' · ' : '') + khop.length + ' học phần';
    truoc.hidden = sau.hidden = soTrang === 1;
    truoc.disabled = trang === 1;
    sau.disabled = trang === soTrang;
  }
  truoc.addEventListener('click', function () { trang--; ve(); });
  sau.addEventListener('click', function () { trang++; ve(); });
  input.addEventListener('input', function () { trang = 1; ve(); mo(true); });
  input.addEventListener('keydown', function (e) {
    if (e.key !== 'Enter') return;
    e.preventDefault();                            // Enter để chọn môn, không phải để Lưu
    var thay = muc.filter(function (l) { return !l.hidden; });
    if (combo && input.value.trim() && soTrang === 1 && thay.length === 1) {      // chỉ còn đúng 1 môn khớp thì chọn luôn
      thay[0].querySelector('input').checked = true;
      input.value = '';
      ve();
      veDaChon();
    }
  });
  if (combo) {
    input.addEventListener('focus', function () { mo(true); });
    input.addEventListener('click', function () { mo(true); });
    document.addEventListener('mousedown', function (e) { if (!combo.contains(e.target)) mo(false); });      // bấm ra ngoài
    combo.addEventListener('focusout', function (e) { if (e.relatedTarget && !combo.contains(e.relatedTarget)) mo(false); });   // Tab sang ô khác
    combo.addEventListener('keydown', function (e) { if (e.key === 'Escape') mo(false); });
  }
  if (khoa) khoa.addEventListener('change', function () { trang = 1; ve(); });

  // Dòng "Đã chọn": cho thấy cả những môn đang nằm ở trang khác; bấm vào môn để bỏ chọn
  var daChon = document.querySelector(box.getAttribute('data-da-chon'));
  function veDaChon() {
    if (!daChon) return;
    var ds = muc.filter(function (l) { return l.querySelector('input').checked; });
    daChon.textContent = ds.length ? 'Đã chọn ' + ds.length + ': ' : 'Chưa chọn học phần nào.';
    ds.forEach(function (l) {
      var nut = document.createElement('button');
      nut.type = 'button';
      nut.className = 'picked';
      nut.textContent = l.textContent.trim() + ' ×';
      nut.title = 'Bấm để bỏ chọn';
      nut.addEventListener('click', function () { l.querySelector('input').checked = false; veDaChon(); });
      daChon.append(nut);
    });
  }
  box.addEventListener('change', veDaChon);
  ve();
  veDaChon();
});

// Bộ lọc phụ thuộc: Khoa/Trường -> Ngành -> Học phần (mục sau chỉ hiện các lựa chọn liên quan mục trước)
(function () {
  var dv = document.getElementById('dv'), ng = document.getElementById('nganh'), hp = document.getElementById('hp');
  if (!dv || !ng || !hp) return;
  var mon = document.getElementById('mon');            // môn chung / môn riêng
  function show(opt, ok) { opt.hidden = !ok; opt.disabled = !ok; }
  function list(v) { return v ? v.split(',') : []; }
  function refresh(resetNganh, resetHp) {
    Array.prototype.forEach.call(ng.options, function (o) {
      if (o.value === '') return;
      show(o, !dv.value || o.getAttribute('data-dv') === dv.value);
    });
    if (resetNganh && ng.selectedOptions[0] && ng.selectedOptions[0].disabled) ng.value = '';
    Array.prototype.forEach.call(hp.options, function (o) {
      if (o.value === '') return;
      var ok = true;
      if (ng.value) ok = list(o.getAttribute('data-nganh')).indexOf(ng.value) !== -1;
      else if (dv.value) ok = list(o.getAttribute('data-dv')).indexOf(dv.value) !== -1;
      var soNganh = list(o.getAttribute('data-nganh')).length;
      if (mon && mon.value === 'chung') ok = ok && soNganh >= 2;
      if (mon && mon.value === 'rieng') ok = ok && soNganh === 1;
      show(o, ok);
    });
    if (resetHp && hp.selectedOptions[0] && hp.selectedOptions[0].disabled) hp.value = '';
  }
  dv.addEventListener('change', function () { refresh(true, true); });
  ng.addEventListener('change', function () { refresh(false, true); });
  if (mon) mon.addEventListener('change', function () { refresh(false, true); });
  refresh(false, false);
})();
// Trang xuất danh sách: Khoa/Trường -> Ngành -> Chương trình đào tạo
(function () {
  var dv = document.getElementById('x-dv'), ng = document.getElementById('x-nganh'), ct = document.getElementById('x-ctdt');
  if (!dv || !ng || !ct) return;
  function show(o, ok) { o.hidden = !ok; o.disabled = !ok; }
  function refresh(resetNg, resetCt) {
    Array.prototype.forEach.call(ng.options, function (o) {
      if (o.value === '') return;
      show(o, !dv.value || o.getAttribute('data-dv') === dv.value);
    });
    if (resetNg && ng.selectedOptions[0] && ng.selectedOptions[0].disabled) ng.value = '';
    Array.prototype.forEach.call(ct.options, function (o) {
      if (o.value === '') return;
      var ok = true;
      if (ng.value) ok = o.getAttribute('data-nganh') === ng.value;
      else if (dv.value) ok = o.getAttribute('data-dv') === dv.value;
      show(o, ok);
    });
    Array.prototype.forEach.call(ct.querySelectorAll('optgroup'), function (g) {
      var any = Array.prototype.some.call(g.children, function (o) { return !o.disabled; });
      g.hidden = !any;
    });
    if (resetCt && ct.selectedOptions[0] && ct.selectedOptions[0].disabled) ct.value = '';
  }
  dv.addEventListener('change', function () { refresh(true, true); });
  ng.addEventListener('change', function () { refresh(false, true); });
  refresh(false, false);
})();
// Nút 3 chấm: bấm để mở/đóng menu, bấm ra ngoài hoặc nhấn Esc thì đóng
document.addEventListener('click', function (e) {
  var btn = e.target.closest('[data-more]');
  document.querySelectorAll('[data-more]').forEach(function (b) {
    var menu = b.nextElementSibling;
    var mo = b === btn && menu.hidden;          // chỉ mở menu của nút vừa bấm, các menu khác đóng lại
    menu.hidden = !mo;
    b.setAttribute('aria-expanded', mo ? 'true' : 'false');
  });
});
document.addEventListener('keydown', function (e) {
  if (e.key === 'Escape') {
    document.querySelectorAll('[data-more]').forEach(function (b) {
      b.nextElementSibling.hidden = true;
      b.setAttribute('aria-expanded', 'false');
    });
  }
});

// Mở hộp thoại: <button data-open-dialog="id-cua-dialog">; đóng: <button data-close-dialog>
document.addEventListener('click', function (e) {
  var open = e.target.closest('[data-open-dialog]');
  if (open) {
    document.getElementById(open.getAttribute('data-open-dialog')).showModal();
  }
  var close = e.target.closest('[data-close-dialog]');
  if (close) {
    close.closest('dialog').close();
  }
});

// Cột "Danh sách tài liệu" ở trang chủ: lọc ngay trên trang theo chữ đang gõ VÀ loại đang chọn, không cần tải lại
(function () {
  var box = document.getElementById('doc-list');
  if (!box) return;                                // trang khác không có cột này
  var q = document.getElementById('dl-q'), dem = document.getElementById('dl-count'), loai = '';
  var xem = document.getElementById('dl-all'), gocHref = xem.getAttribute('href'), gocChu = xem.textContent;
  // Kho quá lớn thì cột này chỉ tải một phần tài liệu, khi đó số đếm ở đây chưa đủ nên không ghi vào liên kết
  var duDanhSach = box.querySelectorAll('li').length >= Number(xem.getAttribute('data-tong'));

  // Đổi "Xem tất cả" theo đúng từ khóa và loại đang chọn, ví dụ: index.php?r=tailieu/index&q=web&loai=slide
  function doiXemTatCa(con) {
    var tuKhoa = q.value.trim(), href = gocHref;
    if (tuKhoa) href += '&q=' + encodeURIComponent(tuKhoa);   // mã hóa để dấu cách, &, # không làm hỏng địa chỉ
    if (loai) href += '&loai=' + encodeURIComponent(loai);
    xem.setAttribute('href', href);
    xem.textContent = href === gocHref ? gocChu
      : duDanhSach ? 'Xem tất cả ' + con + ' tài liệu phù hợp' : 'Xem tất cả tài liệu phù hợp';
    xem.hidden = duDanhSach && con === 0;                     // không có kết quả thì ẩn liên kết
  }

  function loc() {
    var tu = boDau(q.value.trim()), con = 0;
    box.querySelectorAll('li').forEach(function (li) {
      var khop = (loai === '' || li.getAttribute('data-loai') === loai) && boDau(li.getAttribute('data-tim')).indexOf(tu) !== -1;
      li.hidden = !khop;
      if (khop) con++;
    });
    dem.textContent = con;
    doiXemTatCa(con);
  }
  q.addEventListener('input', loc);
  box.querySelectorAll('.dl-chips button').forEach(function (nut) {
    nut.addEventListener('click', function () {
      loai = nut.getAttribute('data-loai');
      box.querySelectorAll('.dl-chips button').forEach(function (n) {
        n.setAttribute('aria-pressed', n === nut ? 'true' : 'false');
      });
      loc();
    });
  });
  box.querySelector('.dl-toggle').addEventListener('click', function () {
    var than = document.getElementById('dl-body');
    than.hidden = !than.hidden;
    this.setAttribute('aria-expanded', than.hidden ? 'false' : 'true');
  });
})();

// Form tài khoản: chỉ giảng viên mới thuộc một khoa, vai trò khác thì ẩn ô chọn khoa
(function () {
  var vt = document.getElementById('v'), khung = document.getElementById('gv-khoa');
  if (!vt || !khung) return;                       // trang khác không có form này
  function capNhat() {
    khung.hidden = vt.value !== 'giang_vien';
    document.getElementById('gv-dv').required = !khung.hidden;   // ô đang ẩn thì không được bắt buộc, nếu không sẽ không bấm Lưu được
  }
  vt.addEventListener('change', capNhat);
  capNhat();
})();
