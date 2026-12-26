<style>
	.qp-page{ position: relative; height: 1664px; width: 1150px; max-width: 1150px; padding: 34px 40px 0 !important; margin: 0 auto 20px !important; background: #fff; color: #000; font-family: Arial, Helvetica, sans-serif; overflow: hidden; }
	.qp-page.qp-long{ height: auto; min-height: 1664px; overflow: visible; padding-bottom: 110px !important; }
	.qp-page *{ box-sizing: border-box; letter-spacing: normal; }
	.qp-body{ height: 1490px; }
	.qp-long .qp-body{ height: auto; min-height: 1490px; }
	.qp-foot{ position: absolute; left: 55px; right: 55px; bottom: 24px; }
	.qp-foot .address{ margin-top: 8px; text-align: center; white-space: nowrap; font-size: 8.5px; font-weight: 700; color: #000; }

	/* cover, as in the client's form */
	.qp-cover .qp-body{ position: relative; }
	.qp-cover-logo{ position: absolute; top: 0; left: 33%; width: 34%; }
	.qp-cover-name{ position: absolute; top: 215px; left: 0; right: 0; text-align: center; border-bottom: 14px solid #000; padding-bottom: 8px; }
	.qp-cover-name b{ display: block; font: bold 48px/1.2 Verdana, Arial, sans-serif; color: #c00000; }
	.qp-cover-name span{ font: bold 23px/1.3 Verdana, Arial, sans-serif; }
	.qp-circle{ position: absolute; width: 17.6%; }
	.qp-swoosh{ position: absolute; left: 0; bottom: 0; width: 100%; height: 130px; }
	.qp-box{ position: absolute; left: 20.5%; right: 0; border: 3px solid #000; min-height: 56px; display: flex; align-items: center; background: #fff; font-weight: 700; }
	.qp-box > span:first-child{ flex: 0 0 250px; font-size: 26px; padding: 6px 12px; }
	.qp-box > span:nth-child(2){ flex: 1 1 0; min-width: 0; font-size: 23px; padding: 6px 12px; overflow-wrap: anywhere; }
	.qp-box .rev{ flex: 0 0 170px; border-left: 1px solid #000; font-size: 23px; padding: 6px 12px; }
	.qp-box .contact{ display: flex; flex-wrap: wrap; font-size: 16px; }
	.qp-box .contact span{ margin-right: 34px; }

	/* content pages */
	.qp-head{ display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #333399; padding-bottom: 8px; margin-bottom: 14px; font-weight: 700; font-size: 16px; }
	.qp-head img{ height: 62px; }
	.qp-row{ display: flex; border: 1px solid #000; border-top: 0; font-size: 15px; line-height: 1.3; }
	.qp-row > div{ flex: 0 0 auto; padding: 6px 7px; border-left: 1px solid #000; display: flex; align-items: center; justify-content: center; text-align: center; overflow-wrap: anywhere; }
	.qp-row > div:first-child{ border-left: 0; }
	.qp-row > div.txt{ flex: 1 1 0; min-width: 0; justify-content: flex-start; text-align: left; white-space: pre-wrap; }
	.qp-row.first{ border-top: 1px solid #000; }
	.qp-row.th{ font-weight: 700; background: #ccccff; }
	.qp-row.jcf > div{ flex: 1 1 0; min-width: 0; }
	.qp-row.jcf.th{ background: #333399; color: #fff; }
	.w-code{ width: 82px; } .w-qty{ width: 70px; } .w-price{ width: 110px; } .w-unit{ width: 118px; } .w-total{ width: 130px; }
	.qp-bar{ background: #333399; color: #fff; font-weight: 700; font-size: 18px; padding: 8px 10px; border: 1px solid #000; margin-top: 16px; text-align: center; }
	.qp-bar.sub{ background: #ccccff; color: #000; font-size: 17px; text-align: left; margin-top: 0; border-top: 0; }
	.qp-bar.top{ margin-top: 0; border-top: 1px solid #000; }
	.qp-row.term{ font-size: 16px; }
	.qp-row.term > .w-no{ width: 64px; }
	.qp-sign{ display: flex; border: 1px solid #000; margin-top: 0; border-top: 0; height: 300px; }
	.qp-sign > div{ flex: 1 1 0; min-width: 0; border-left: 1px solid #000; text-align: center; padding: 10px; font-size: 16px; }
	.qp-sign > div:first-child{ border-left: 0; }
	.qp-sign b{ display: block; margin-bottom: 10px; }
	.qp-sign img{ max-width: 60%; height: 100px; object-fit: contain; }
	.qp-sign .stamped img{ max-width: 40%; }
	.qp-sign .stamped img.stamp{ flex: 0 0 auto; width: 206px; max-width: none; height: 215px; }
	.qp-sign .stamped{ display: flex; justify-content: center; align-items: center; }
	#qp-source{ width: 1150px; margin: auto; }
</style>
