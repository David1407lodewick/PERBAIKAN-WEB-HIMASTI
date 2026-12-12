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

WebUI.click(findTestObject('Page_Beranda  HIMASTI IT Del/button_Layanan'))

WebUI.click(findTestObject('Page_Beranda  HIMASTI IT Del/span_Open Recruitment'))

WebUI.click(findTestObject('Page_Open Recruitment Pengurus  HIMASTI IT Del/a_Masuk untuk Mendaftar'))

WebUI.click(findTestObject('Page_Masuk  HIMASTI IT Del  HIMASTI IT Del/input_namadel.ac.id'))

WebUI.click(findTestObject('Page_Masuk  HIMASTI IT Del  HIMASTI IT Del/section_MasukPilih peran masuk Anda.Anggota (aku'))

WebUI.click(findTestObject('Page_Masuk  HIMASTI IT Del  HIMASTI IT Del/span_HIMASTI'))

WebUI.click(findTestObject('Page_Beranda  HIMASTI IT Del/span_Layanan'))

WebUI.click(findTestObject('Page_Beranda  HIMASTI IT Del/span_Aspirasi'))

WebUI.click(findTestObject('Page_Kotak Aspirasi  HIMASTI IT Del/a_Masuk sebagai Anggota'))

WebUI.click(findTestObject('Page_Masuk  HIMASTI IT Del  HIMASTI IT Del/span_HIMASTI'))

WebUI.click(findTestObject('Page_Beranda  HIMASTI IT Del/button_Layanan'))

