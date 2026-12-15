import static com.kms.katalon.core.checkpoint.CheckpointFactory.findCheckpoint
import static com.kms.katalon.core.testcase.TestCaseFactory.findTestCase
import static com.kms.katalon.core.testdata.TestDataFactory.findTestData
import static com.kms.katalon.core.testobject.ObjectRepository.findTestObject
import static com.kms.katalon.core.testobject.ObjectRepository.findWindowsObject
import com.kms.katalon.core.checkpoint.Checkpoint as Checkpoint
import com.kms.katalon.core.cucumber.keyword.CucumberBuiltinKeywords as CucumberKW
import com.kms.katalon.core.llm.keyword.LlmKeywords as LLM
import com.kms.katalon.core.mobile.keyword.MobileBuiltInKeywords as Mobile
import com.kms.katalon.core.model.FailureHandling as FailureHandling
import com.kms.katalon.core.testcase.TestCase as TestCase
import com.kms.katalon.core.testdata.TestData as TestData
import com.kms.katalon.core.testng.keyword.TestNGBuiltinKeywords as TestNGKW
import com.kms.katalon.core.testobject.TestObject as TestObject
import com.kms.katalon.core.webservice.keyword.WSBuiltInKeywords as WS
import com.kms.katalon.core.webui.keyword.WebUiBuiltInKeywords as WebUI
import com.kms.katalon.core.windows.keyword.WindowsBuiltinKeywords as Windows
import internal.GlobalVariable as GlobalVariable
import org.openqa.selenium.Keys as Keys

WebUI.openBrowser(null)

WebUI.navigateToUrl('http://127.0.0.1:8000/')

WebUI.click(findTestObject('Page_Beranda  HIMASTI IT Del/a_Masuk'))

WebUI.click(findTestObject('Page_Masuk  HIMASTI IT Del  HIMASTI IT Del/button_Masuk dengan Akun SDI IT Del'))

WebUI.setText(findTestObject('Page_ITDel SDI - OpenID Login  HIMASTI/input_mt-1 w-full rounded-xl border border-slate'), 
    'ifs23001')

WebUI.setEncryptedText(findTestObject('Page_ITDel SDI - OpenID Login  HIMASTI/input_mt-1 w-full rounded-xl border border-sl'), 
    'r+z7CLmdFeJ1aj4mlI2x6w==')

WebUI.setEncryptedText(findTestObject('Page_ITDel SDI - OpenID Login  HIMASTI/input_mt-1 w-full rounded-xl border border-sl_1'), 
    'r+z7CLmdFeJ1aj4mlI2x6w==')

WebUI.sendKeys(findTestObject('Page_ITDel SDI - OpenID Login  HIMASTI/input_mt-1 w-full rounded-xl border border-sl_1'), 
    Keys.chord(Keys.ENTER))

WebUI.setEncryptedText(findTestObject('Page_ITDel SDI - OpenID Login  HIMASTI/input_mt-1 w-full rounded-xl border border-sl_1'), 
    'r+z7CLmdFeJ1aj4mlI2x6w==')

WebUI.sendKeys(findTestObject('Page_ITDel SDI - OpenID Login  HIMASTI/input_mt-1 w-full rounded-xl border border-sl_1'), 
    Keys.chord(Keys.ENTER))

WebUI.setText(findTestObject('Page_ITDel SDI - OpenID Login  HIMASTI/input_mt-1 w-full rounded-xl border border-slate'), 
    'ifs24001')

WebUI.sendKeys(findTestObject('Page_ITDel SDI - OpenID Login  HIMASTI/input_mt-1 w-full rounded-xl border border-slate'), 
    Keys.chord(Keys.ENTER))

WebUI.setText(findTestObject('Page_ITDel SDI - OpenID Login  HIMASTI/input_000000'), '863646')

WebUI.sendKeys(findTestObject('Page_ITDel SDI - OpenID Login  HIMASTI/input_000000'), Keys.chord(Keys.ENTER))

WebUI.click(findTestObject('Page_Dashboard Anggota  HIMASTI IT Del/a_Aspirasi ke MPH'))

WebUI.setText(findTestObject('Page_Aspirasi ke MPH  HIMASTI IT Del/input_Judul Singkat'), ' ')

WebUI.setText(findTestObject('Page_Aspirasi ke MPH  HIMASTI IT Del/textarea_Isi Aspirasi _ Masukan'), ' ')

WebUI.click(findTestObject('Page_Aspirasi ke MPH  HIMASTI IT Del/button_Kirim Aspirasi'))

