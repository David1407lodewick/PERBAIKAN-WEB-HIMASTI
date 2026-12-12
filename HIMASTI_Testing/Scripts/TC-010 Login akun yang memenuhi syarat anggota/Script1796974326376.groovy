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

WebUI.setText(findTestObject('Page_Masuk  HIMASTI IT Del  HIMASTI IT Del/input_namadel.ac.id'), '11S24031')

WebUI.setEncryptedText(findTestObject('Page_Masuk  HIMASTI IT Del  HIMASTI IT Del/input_'), 'rZJP95Qhgv6VGwnrsY/haA==')

WebUI.sendKeys(findTestObject('Page_Masuk  HIMASTI IT Del  HIMASTI IT Del/input_'), Keys.chord(Keys.ENTER))

WebUI.click(findTestObject('Page_Dashboard Anggota  HIMASTI IT Del/a_Profil Saya (SDI)'))

WebUI.click(findTestObject('Page_Profil Saya  HIMASTI IT Del/img_Logo HIMASTI'))

WebUI.click(findTestObject('Page_Beranda  HIMASTI IT Del/span_nav-chevron-trigger'))

WebUI.click(findTestObject('Page_Beranda  HIMASTI IT Del/svg_lucide lucide-chevron-down'))

WebUI.click(findTestObject('Page_Beranda  HIMASTI IT Del/button_Keluar (Logout)'))

