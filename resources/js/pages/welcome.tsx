import axios from "axios";
import { useState, type ChangeEvent } from "react";

export default function Welcome() {

    const [file, setFile] = useState<File | null>(null);
    const [result, setResult] = useState<unknown[]>([]);

    const submit = async (e: React.FormEvent<HTMLFormElement>) => {
        e.preventDefault();

        if (!file) return;

        const formData = new FormData();
        formData.append("file", file, file.name);

        const response = await axios.post("/api/upload", formData, {
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        });
        setResult(response.data);
    };

    const handleFileChange = (e: ChangeEvent<HTMLInputElement>) => {
        if (e.target.files && e.target.files.length > 0) {
            setFile(e.target.files[0])
        }
    }

    return (
        <>
            <div className="flex min-h-screen flex-col items-center bg-[#FDFDFC] p-6 text-[#1b1b18] lg:justify-center lg:p-8 dark:bg-[#0a0a0a] gap-[20px]">
                <div className='bg-white rounded-2xl p-[20px] w-[825px] flex flex-col gap-[20px]'>
                    <form onSubmit={submit}>
                        <h1>Upload CSV</h1>
                        <input
                            type='file'
                            accept='.csv'
                            onChange={handleFileChange}
                        />
                        <button type="submit" disabled={!file}>
                            Upload
                        </button>
                    </form>
                </div>

                <div className='bg-white rounded-2xl p-[20px] w-[825px]'>
                    {
                        result && result.length > 0 ? (
                            <pre>
                                {
                                    JSON.stringify(result, null, 2)
                                }
                            </pre>
                        ) : (
                            <p>
                                Please upload a file
                            </p>
                        )
                    }
                </div>
            </div>
        </>
    );
}
